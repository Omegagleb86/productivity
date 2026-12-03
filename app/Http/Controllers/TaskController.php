<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

use function Illuminate\Support\now;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(Request $request)
    {
        $perpage = $request->query('perpage', 4);
        $sort = $request->query('sort', 'date_start');
        $direction = $request->query('direction', 'asc');

        $allowedSorts = [
            'id',
            'name',
            'category_id',
            'status',
            'score_points',
            'importance',
            'urgency',
            'date_start',
            'date_end',
            'completed_at',
        ];

        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'date_start';
        }

        if (!in_array($direction, ['asc', 'desc'], true)) {
            $direction = 'asc';
        }

        return view('tasks', [
            'tasks' => Auth::user()->tasks()
                ->orderBy('tasks.' . $sort, $direction)
                ->orderBy('tasks.id', 'asc')
                ->paginate($perpage)
                ->withQueryString(),

            'sort' => $sort,
            'direction' => $direction,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('task_create', [
            'categories' => Auth::user()->categories()->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|integer|exists:categories,id',
            'status' => 'required|integer|in:0,1,2',
            'score_points' => 'required|integer|min:1',
            'importance' => 'boolean',
            'urgency' => 'boolean',
            'date_start' => 'required|date',
            'date_end' => 'nullable|date|after_or_equal:date_start',
        ]);

        $task = new Task($validated);
        $task->completed_at = $task->status == 2 ? now() : null;
        $task->save();

        return redirect('task');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('task', [
            'task' => Task::where('id', $id)->first(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $task = Auth::user()->tasks()->findOrFail($id);

        if (! Gate::allows('edit-task', $task)) {
            return redirect('/task')->withErrors([
                'error' => 'У вас нет разрешения на изменение карточки номера ' . $id,
            ]);
        }

        return view('task_edit', [
            'task' => Task::all()->where('id', $id)->first(),
            'categories' => Auth::user()->categories()->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|integer|exists:categories,id',
            'status' => 'required|integer|in:0,1,2',
            'score_points' => 'required|integer|min:1',
            'importance' => 'boolean',
            'urgency' => 'boolean',
            'date_start' => 'required|date',
            'date_end' => 'nullable|date|after_or_equal:date_start',
        ]);

        $task = Task::all()->where('id', $id)->first();
        $task->name = $validated['name'];
        $task->category_id = $validated['category_id'];
        $task->status = $validated['status'];
        $task->score_points = $validated['score_points'];
        $task->importance = $validated['importance'] ?? false;
        $task->urgency = $validated['urgency'] ?? false;
        $task->date_start = $validated['date_start'];
        $task->date_end = $validated['date_end'];
        $task->parent_id = null;
        $task->completed_at = $task->status == 2 ? now() : null;
        $task->save();

        return redirect('task');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if (! Gate::allows('destroy-task', Task::all()->where('id', $id)->first())) {
            return redirect('/error')->with('message', 'У вас нет разрешения на удаления карточки номер ' . $id);
        }

        Task::destroy($id);
        return redirect('task')->withErrors([
            'information' => 'Вы успешно удалили запись',
        ]);
    }

    public function repeat($id)
    {
        $task = Auth::user()->tasks()->findOrFail($id);

        if ($task->parent_id !== null) {
            return redirect('task')->withQueryString()->withErrors([
                'error' => 'Задача уже является повторяющейся',
            ]);
        }

        return view('task_repeat', [
            'task' => $task,
        ]);
    }

    public function storeRepeat(Request $request, $id)
    {
        $validated = $request->validate([
            'days' => ['required', 'array', 'min:1', 'max:7'],
            'days.*' => ['required', 'integer', 'between:1,7', 'distinct'],
            'weeks' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $task = Auth::user()->tasks()->findOrFail($id);

        if ($task->parent_id !== null) {
            return redirect('task')->withQueryString()->withErrors([
                'error' => 'Задача уже является повторяющейся',
            ]);
        }

        $days = array_map('intval', $validated['days']);
        $weeks = (int) $validated['weeks'];

        $start = Carbon::parse($task->date_start);
        $end = $start->copy()->addWeeks($weeks);

        $dates = [];

        for (
            $date = $start->copy()->addDay();
            $date->lt($end);
            $date->addDay()
        ) {
            if (in_array($date->dayOfWeekIso, $days, true)) {
                $dates[] = $date->copy();
            }
        }

        if (count($dates) + 1 > 100) {
            throw ValidationException::withMessages([
                'weeks' => 'Количество задач не должно превышать 100.',
            ]);
        }

        DB::transaction(function () use ($task, $start, $dates) {
            $task->parent_id = $task->id;
            $task->save();

            foreach ($dates as $date) {
                $newTask = $task->replicate();

                $newTask->parent_id = $task->id;
                $newTask->date_start = $date;
                $newTask->status = 0;
                $newTask->completed_at = null;

                if ($task->date_end !== null) {
                    $newTask->date_end = Carbon::parse($task->date_end)
                        ->addDays($start->diffInDays($date));
                }

                $newTask->save();
            }
        });

        return redirect('/task');
    }

    public function editRepeat($parent_id)
    {
        $tasks = Auth::user()->tasks()
            ->where('tasks.parent_id', $parent_id)
            ->orderBy('tasks.date_start', 'asc')
            ->get();

        abort_if($tasks->isEmpty(), 404);

        return view('task_repeat_edit', [
            'task' => $tasks->first(),
            'tasks' => $tasks,
            'categories' => Auth::user()->categories()->get(),
        ])->withErrors([
            'information' => 'Изменения будут применены ко всем задачам этой серии.',
        ]);
    }

    public function updateRepeat(Request $request, $parent_id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')
                    ->where('user_id', Auth::id()),
            ],

            'score_points' => 'required|integer|min:1',
            'importance' => 'required|boolean',
            'urgency' => 'required|boolean',
        ]);

        $tasks = Auth::user()->tasks()
            ->where('tasks.parent_id', $parent_id);

        abort_unless($tasks->exists(), 404);

        $tasks->update([
            'tasks.name' => $validated['name'],
            'tasks.category_id' => $validated['category_id'],
            'tasks.score_points' => $validated['score_points'],
            'tasks.importance' => $validated['importance'],
            'tasks.urgency' => $validated['urgency'],
        ]);

        return redirect('/task');
    }

    public function destroyRepeat($parent_id)
    {
        $tasks = Auth::user()->tasks()
            ->where('tasks.parent_id', $parent_id);

        abort_unless($tasks->exists(), 404);

        $tasks->delete();

        return redirect('/task')->withErrors([
            'information' => 'Повторяющиеся записи №' . $parent_id . ' были удалены.',
        ]);
    }
}
