@extends('layout')
@section('content')
<div class="max-w-[1600px] mx-auto px-6 py-8">

    {{-- Заголовок страницы --}}
    <div class="flex flex-wrap items-center
                justify-between gap-4 mb-8">

        <div>
            <h1 class="text-3xl font-bold text-content">
                Список задач
            </h1>

            <p class="text-sm text-muted mt-2">
                Управление задачами и отслеживание их выполнения
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">

            {{-- Форма сортировки --}}
            <form method="GET"
                  action="{{ url('task') }}"
                  class="flex flex-wrap items-center gap-2">

                {{-- Сохраняем количество записей на странице --}}
                <input type="hidden"
                       name="perpage"
                       value="{{ $tasks->perPage() }}">

                {{-- Поле сортировки --}}
                <select name="sort"
                        aria-label="Поле сортировки"
                        class="px-4 py-3 rounded-lg
                               bg-surface text-content
                               border border-border
                               outline-none
                               focus:border-primary
                               focus:ring-2 focus:ring-primary/20
                               transition-colors cursor-pointer">

                    <option value="id"
                            @selected($sort === 'id')>
                        По номеру
                    </option>

                    <option value="name"
                            @selected($sort === 'name')>
                        По названию
                    </option>

                    <option value="category_id"
                            @selected($sort === 'category_id')>
                        По категории (ID)
                    </option>

                    <option value="status"
                            @selected($sort === 'status')>
                        По статусу
                    </option>

                    <option value="score_points"
                            @selected($sort === 'score_points')>
                        По сложности
                    </option>

                    <option value="importance"
                            @selected($sort === 'importance')>
                        По важности
                    </option>

                    <option value="urgency"
                            @selected($sort === 'urgency')>
                        По срочности
                    </option>

                    <option value="date_start"
                            @selected($sort === 'date_start')>
                        По дате начала
                    </option>

                    <option value="date_end"
                            @selected($sort === 'date_end')>
                        По дате окончания
                    </option>

                    <option value="completed_at"
                            @selected($sort === 'completed_at')>
                        По дате выполнения
                    </option>

                </select>

                {{-- Направление сортировки --}}
                <select name="direction"
                        aria-label="Направление сортировки"
                        class="px-4 py-3 rounded-lg
                               bg-surface text-content
                               border border-border
                               outline-none
                               focus:border-primary
                               focus:ring-2 focus:ring-primary/20
                               transition-colors cursor-pointer">

                    <option value="asc"
                            @selected($direction === 'asc')>
                        По возрастанию
                    </option>

                    <option value="desc"
                            @selected($direction === 'desc')>
                        По убыванию
                    </option>

                </select>

                {{-- Применение сортировки --}}
                <button type="submit"
                        class="px-5 py-3 rounded-lg
                               bg-surface text-primary
                               border border-border
                               hover:bg-primary
                               hover:text-on-primary
                               font-medium
                               transition-colors cursor-pointer">

                    Сортировать

                </button>

            </form>

            {{-- Добавление задачи --}}
            <a href="{{ url('task/create') }}"
               class="inline-flex items-center gap-2
                      bg-primary hover:bg-primary-hover
                      text-on-primary font-medium
                      px-5 py-3 rounded-lg transition-colors">

                <span class="text-xl leading-none">+</span>

                Добавить задачу

            </a>

        </div>

    </div>


















































    {{-- Контейнер таблицы --}}
    <div class="bg-surface border border-border
                rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left whitespace-nowrap">
                {{-- Заголовки таблицы --}}
                <thead class="bg-background text-muted
                              text-xs uppercase border-b border-border">
                    <tr>
                        <th class="px-4 py-4 font-semibold">ID</th>
                        <th class="px-4 py-4 font-semibold">Категория</th>
                        <th class="px-4 py-4 font-semibold">Наименование</th>
                        <th class="px-4 py-4 font-semibold">Статус</th>
                        <th class="px-4 py-4 font-semibold">Сложность</th>
                        <th class="px-4 py-4 font-semibold">Важность</th>
                        <th class="px-4 py-4 font-semibold">Срочность</th>
                        <th class="px-4 py-4 font-semibold">Дата начала</th>
                        <th class="px-4 py-4 font-semibold">Дедлайн</th>
                        <th class="px-4 py-4 font-semibold">Parent ID</th>
                        <th class="px-4 py-4 font-semibold">Завершение</th>
                        <th class="px-4 py-4 font-semibold">Действия</th>
                    </tr>
                </thead>
                {{-- Содержимое таблицы --}}
                <tbody class="divide-y divide-border text-content">
                    @foreach ($tasks as $task)
                        <tr class="hover:bg-background transition-colors">
                            {{-- ID --}}
                            <td class="px-4 py-4 text-muted">
                                {{ $task->id }}
                            </td>
                            {{-- Категория --}}
                            <td class="px-4 py-4">
                                {{ $task->category_id }}
                            </td>
                            {{-- Наименование --}}
                            <td class="px-4 py-4 font-medium text-content">
                                {{ $task->name }}
                            </td>
                            {{-- Статус --}}
                            <td class="px-4 py-4">
                                @switch($task->status)
                                    @case(0)
                                        <span class="inline-flex items-center
                                                     px-3 py-1 rounded-full
                                                     bg-background text-muted
                                                     text-xs font-medium">
                                            Не начато
                                        </span>
                                        @break
                                    @case(1)
                                        <span class="inline-flex items-center
                                                     px-3 py-1 rounded-full
                                                     bg-info-soft text-info
                                                     text-xs font-medium">
                                            В процессе
                                        </span>
                                        @break
                                    @case(2)
                                        <span class="inline-flex items-center
                                                     px-3 py-1 rounded-full
                                                     bg-success-soft text-success
                                                     text-xs font-medium">
                                            Выполнено
                                        </span>
                                        @break
                                    @default
                                        {{ $task->status }}
                                @endswitch
                            </td>
                            {{-- Сложность --}}
                            <td class="px-4 py-4 text-center">
                                <span class="inline-flex items-center
                                             justify-center min-w-8 h-8
                                             px-2 rounded-lg bg-background
                                             text-content font-semibold">
                                    {{ $task->score_points }}
                                </span>
                            </td>
                            {{-- Важность --}}
                            <td class="px-4 py-4">
                                @if ($task->importance)
                                    <span class="bg-warning-soft text-warning
                                                 px-3 py-1 rounded-full
                                                 text-xs font-medium">
                                        Важная
                                    </span>
                                @else
                                    <span class="text-muted">
                                        Нет
                                    </span>
                                @endif
                            </td>
                            {{-- Срочность --}}
                            <td class="px-4 py-4">
                                @if ($task->urgency)
                                    <span class="bg-danger-soft text-danger
                                                 px-3 py-1 rounded-full
                                                 text-xs font-medium">
                                        Срочная
                                    </span>
                                @else
                                    <span class="text-muted">
                                        Нет
                                    </span>
                                @endif
                            </td>
                            {{-- Дата начала --}}
                            <td class="px-4 py-4">
                                {{ $task->date_start ?? '—' }}
                            </td>
                            {{-- Дедлайн --}}
                            <td class="px-4 py-4">
                                {{ $task->date_end ?? '—' }}
                            </td>
                            {{-- Родительская задача --}}
                            <td class="px-4 py-4 text-content">
                                {{ $task->parent_id ?? '—' }}
                            </td>
                            {{-- Дата завершения --}}
                            <td class="px-4 py-4 text-content">
                                {{ $task->completed_at ?? '—' }}
                            </td>
                            {{-- Действия --}}
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-2">
                                    {{-- Редактирование --}}
                                    <a href="{{ url('task/edit/'.$task->id) }}"
                                       class="bg-background text-primary
                                              hover:bg-primary hover:text-on-primary
                                              text-xs font-medium
                                              px-3 py-2 rounded-lg
                                              transition-colors">
                                        Редактировать
                                    </a>
                                    {{-- Удаление --}}
                                    <a href="{{ url('task/destroy/'.$task->id) }}"
                                       class="bg-danger-soft text-danger
                                              hover:text-danger-hover
                                              text-xs font-medium
                                              px-3 py-2 rounded-lg
                                              transition-colors">
                                        Удалить
                                    </a>
                                    {{-- Создание повторения --}}
                                    @if ($task->parent_id === null)
                                        <a href="{{ route('task.repeat', $task->id) }}"
                                           class="bg-background text-primary
                                                  hover:bg-primary hover:text-on-primary
                                                  px-3 py-2 rounded-lg
                                                  text-xs font-medium
                                                  transition-colors">
                                            Повтор
                                        </a>
                                    @endif
                                    {{-- Редактирование серии --}}
                                    @if ($task->parent_id !== null)
                                        <a href="{{ route('task.repeat.edit', $task->parent_id) }}"
                                           class="bg-background text-primary
                                                  hover:bg-primary hover:text-on-primary
                                                  px-3 py-2 rounded-lg
                                                  text-xs font-medium
                                                  transition-colors">
                                            Редактировать повторяющуюся задачу
                                        </a>
                                    @endif
                                    {{-- Удаление серии --}}
                                    @if ($task->parent_id !== null)
                                        <form action="{{ route('task.repeat.destroy', $task->parent_id) }}"
                                              method="POST"
                                              class="inline"
                                              onsubmit="return confirm('Удалить всю серию задач?')">

                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="bg-danger-soft text-danger
                                                           hover:text-danger-hover
                                                           px-3 py-2 rounded-lg
                                                           text-xs font-medium
                                                           transition-colors
                                                           cursor-pointer">
                                                Удалить повторяющуюся задачу
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{-- Пустая таблица --}}
            @if ($tasks->isEmpty())
                <div class="py-16 text-center">
                    <h3 class="text-lg font-semibold text-content">
                        Задачи отсутствуют
                    </h3>
                    <p class="text-sm text-muted mt-2">
                        Добавьте свою первую задачу
                    </p>
                </div>
            @endif
        </div>
        {{-- Нижняя панель таблицы --}}
        <div class="border-t border-border bg-background
                    px-6 py-4 flex flex-wrap
                    items-center justify-between gap-4">
            {{-- Количество элементов --}}
            <form method="get"
                  action="{{ url('task') }}"
                  class="flex flex-wrap items-center gap-3">
                <label for="perpage"
                       class="text-sm text-muted">
                    Элементов на странице:
                </label>
                <select name="perpage"
                        id="perpage"
                        class="bg-surface text-content
                               border border-border
                               rounded-lg px-3 py-2 text-sm
                               outline-none focus:border-primary
                               focus:ring-2 focus:ring-primary">
                    <option value="1" @if ($tasks->perPage() == 1) selected @endif>1</option>
                    <option value="2" @if ($tasks->perPage() == 2) selected @endif>2</option>
                    <option value="3" @if ($tasks->perPage() == 3) selected @endif>3</option>
                    <option value="4" @if ($tasks->perPage() == 4) selected @endif>4</option>
                    <option value="8" @if ($tasks->perPage() == 8) selected @endif>8</option>
                    <option value="12" @if ($tasks->perPage() == 12) selected @endif>12</option>
                    <option value="16" @if ($tasks->perPage() == 16) selected @endif>16</option>
                </select>
                <button type="submit"
                        class="bg-surface border border-border
                               text-content hover:bg-primary
                               hover:text-on-primary
                               text-sm font-medium px-4 py-2
                               rounded-lg transition-colors
                               cursor-pointer">
                    Изменить
                </button>
            </form>
            {{-- Пагинация --}}
            <div>
                {{ $tasks->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
