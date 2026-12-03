@extends('layout')

@section('content')

<div class="max-w-3xl mx-auto px-4 py-8">

    {{-- Заголовок --}}
    <div class="mb-6">

        <h1 class="text-3xl font-bold text-content">
            Редактирование повтора
        </h1>

        <p class="mt-2 text-muted">
            Изменение общих параметров серии задач
        </p>

    </div>

    <div class="bg-surface rounded-xl border
                border-border shadow-sm p-6">

        {{-- Информация о серии --}}
        <div class="bg-primary/10 border border-primary/30
                    rounded-lg p-4 mb-6">

            <p class="text-sm text-primary font-medium">
                Серия задач №{{ $task->parent_id }}
            </p>

            <h2 class="text-xl font-semibold text-content mt-1">
                {{ $task->name }}
            </h2>

            <p class="text-sm text-muted mt-2">
                Количество связанных задач: {{ $tasks->count() }}
            </p>

        </div>

        <form id="repeat-edit-form"
              action="{{ route('task.repeat.update', $task->parent_id) }}"
              method="POST">

            @csrf
            @method('PUT')

            {{-- Название --}}
            <div class="mb-5">

                <label for="name"
                       class="block text-sm font-semibold text-content mb-2">
                    Название задачи
                </label>

                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $task->name) }}"
                       required
                       class="w-full px-4 py-3 bg-surface
                              text-content border rounded-lg
                              outline-none focus:ring-2
                              focus:ring-primary/20
                              focus:border-primary transition-colors
                              @error('name')
                                  border-danger
                              @else
                                  border-border
                              @enderror">

                @error('name')
                    <p class="mt-2 text-sm text-danger">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            {{-- Категория --}}
            <div class="mb-5">

                <label for="category_id"
                       class="block text-sm font-semibold text-content mb-2">
                    Категория
                </label>

                <select id="category_id"
                        name="category_id"
                        required
                        class="w-full px-4 py-3 bg-surface
                               text-content border rounded-lg
                               outline-none focus:ring-2
                               focus:ring-primary/20
                               focus:border-primary transition-colors
                               @error('category_id')
                                   border-danger
                               @else
                                   border-border
                               @enderror">

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected(old('category_id', $task->category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach

                </select>

                @error('category_id')
                    <p class="mt-2 text-sm text-danger">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            {{-- Сложность --}}
            <div class="mb-5">

                <label for="score_points"
                       class="block text-sm font-semibold text-content mb-2">
                    Сложность
                </label>

                <select id="score_points"
                        name="score_points"
                        class="w-full px-4 py-3 bg-surface
                               text-content border rounded-lg
                               outline-none focus:ring-2
                               focus:ring-primary/20
                               focus:border-primary transition-colors
                               @error('score_points')
                                   border-danger
                               @else
                                   border-border
                               @enderror">

                    @foreach ([1, 2, 3, 5, 8, 13, 21] as $point)
                        <option value="{{ $point }}"
                            @selected(old('score_points', $task->score_points) == $point)>
                            {{ $point }}
                        </option>
                    @endforeach

                </select>

                @error('score_points')
                    <p class="mt-2 text-sm text-danger">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            {{-- Важность и срочность --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">

                <div>

                    <label for="importance"
                           class="block text-sm font-semibold text-content mb-2">
                        Важность
                    </label>

                    <select id="importance"
                            name="importance"
                            class="w-full px-4 py-3 bg-surface
                                   text-content border border-border
                                   rounded-lg outline-none
                                   focus:ring-2 focus:ring-primary/20
                                   focus:border-primary">

                        <option value="0"
                            @selected(old('importance', $task->importance) == 0)>
                            Нет
                        </option>

                        <option value="1"
                            @selected(old('importance', $task->importance) == 1)>
                            Да
                        </option>

                    </select>

                    @error('importance')
                        <p class="mt-2 text-sm text-danger">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <div>

                    <label for="urgency"
                           class="block text-sm font-semibold text-content mb-2">
                        Срочность
                    </label>

                    <select id="urgency"
                            name="urgency"
                            class="w-full px-4 py-3 bg-surface
                                   text-content border border-border
                                   rounded-lg outline-none
                                   focus:ring-2 focus:ring-primary/20
                                   focus:border-primary">

                        <option value="0"
                            @selected(old('urgency', $task->urgency) == 0)>
                            Нет
                        </option>

                        <option value="1"
                            @selected(old('urgency', $task->urgency) == 1)>
                            Да
                        </option>

                    </select>

                    @error('urgency')
                        <p class="mt-2 text-sm text-danger">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

            </div>

            {{-- Связанные задачи --}}
            <div class="mb-6">

                <h2 class="text-lg font-semibold text-content mb-3">
                    Задачи этой серии
                </h2>

                <div class="overflow-x-auto border
                            border-border rounded-lg">

                    <table class="w-full text-sm text-left">

                        <thead class="bg-background text-muted
                                      border-b border-border">
                            <tr>
                                <th class="px-4 py-3">ID</th>
                                <th class="px-4 py-3">Дата начала</th>
                                <th class="px-4 py-3">Дедлайн</th>
                                <th class="px-4 py-3">Статус</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-border text-content">

                            @foreach($tasks as $item)

                                <tr class="hover:bg-background transition-colors">

                                    <td class="px-4 py-3">
                                        {{ $item->id }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $item->date_start }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $item->date_end ?? '—' }}
                                    </td>

                                    <td class="px-4 py-3">

                                        @switch($item->status)

                                            @case(0)
                                                <span class="px-2 py-1 rounded-full
                                                             bg-background text-muted">
                                                    Надо сделать
                                                </span>
                                                @break

                                            @case(1)
                                                <span class="px-2 py-1 rounded-full
                                                             bg-info-soft text-info">
                                                    В процессе
                                                </span>
                                                @break

                                            @case(2)
                                                <span class="px-2 py-1 rounded-full
                                                             bg-success-soft text-success">
                                                    Выполнено
                                                </span>
                                                @break

                                        @endswitch

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <p class="text-sm text-muted mt-3">
                    Даты и статусы отдельных задач останутся неизменными.
                </p>

            </div>

            {{-- Кнопки --}}
            <div class="flex flex-wrap justify-end gap-3">

                <a href="{{ url('/task') }}"
                   class="px-5 py-3 border border-border
                          bg-surface rounded-lg text-content
                          font-medium hover:bg-background
                          transition-colors">

                    Отмена

                </a>

                <button type="submit"
                        class="px-5 py-3 bg-primary text-on-primary
                               font-medium rounded-lg
                               hover:bg-primary-hover
                               transition-colors cursor-pointer">

                    Сохранить всю серию

                </button>

            </div>

        </form>

    </div>

</div>

@endsection
