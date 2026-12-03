@extends('layout')

@section('content')

<div class="max-w-xl mx-auto px-4 py-8">

    <div class="bg-surface rounded-xl shadow-md
                border border-border p-8">

        {{-- Заголовок --}}
        <div class="flex items-center gap-4 mb-6">

            <div class="w-12 h-12 rounded-xl bg-primary/10
                        text-primary flex items-center justify-center">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-6 h-6"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.5"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="m16 3 5 5L9 20l-6 1 1-6L16 3z"/>
                    <path d="m13 6 5 5"/>

                </svg>

            </div>

            <div>
                <h2 class="text-2xl font-bold text-content">
                    Редактирование задачи
                </h2>

                <p class="text-sm text-muted mt-1">
                    Изменение параметров задачи #{{ $task->id }}
                </p>
            </div>

        </div>

        <hr class="border-border mb-6">

        <form method="post"
              action="{{ url('task/update/'.$task->id) }}"
              class="space-y-5">

            @csrf

            {{-- Наименование --}}
            <div>

                <label for="name"
                       class="block text-sm font-medium text-content mb-2">
                    Наименование
                </label>

                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $task->name) }}"
                       class="w-full px-3 py-2 bg-surface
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
                    <p class="text-sm text-danger mt-1">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            {{-- Категория --}}
            <div>

                <label for="category_id"
                       class="block text-sm font-medium text-content mb-2">
                    Категория
                </label>

                <select name="category_id"
                        id="category_id"
                        class="w-full px-3 py-2 bg-surface
                               text-content border rounded-lg
                               outline-none focus:ring-2
                               focus:ring-primary/20
                               focus:border-primary transition-colors
                               @error('category_id')
                                   border-danger
                               @else
                                   border-border
                               @enderror">

                    @foreach ($categories as $category)

                        <option value="{{ $category->id }}"
                            @selected(old('category_id', $task->category_id) == $category->id)>
                            {{ $category->name }}
                        </option>

                    @endforeach

                </select>

                @error('category_id')
                    <p class="text-sm text-danger mt-1">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            {{-- Статус --}}
            <div>

                <label for="status"
                       class="block text-sm font-medium text-content mb-2">
                    Статус
                </label>

                <select name="status"
                        id="status"
                        class="w-full px-3 py-2 bg-surface
                               text-content border rounded-lg
                               outline-none focus:ring-2
                               focus:ring-primary/20
                               focus:border-primary transition-colors
                               @error('status')
                                   border-danger
                               @else
                                   border-border
                               @enderror">

                    @foreach ([0 => 'Не начато', 1 => 'В процессе', 2 => 'Выполнено'] as $status_value => $status_name)

                        <option value="{{ $status_value }}"
                            @selected(old('status', $task->status) == $status_value)>
                            {{ $status_name }}
                        </option>

                    @endforeach

                </select>

                @error('status')
                    <p class="text-sm text-danger mt-1">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            {{-- Сложность --}}
            <div>

                <label for="score_points"
                       class="block text-sm font-medium text-content mb-2">
                    Сложность
                </label>

                <select name="score_points"
                        id="score_points"
                        class="w-full px-3 py-2 bg-surface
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
                    <p class="text-sm text-danger mt-1">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            {{-- Важность и срочность --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <div>

                    <input type="hidden" name="importance" value="0">

                    <label class="flex items-center gap-3
                                  bg-background border border-border
                                  rounded-lg px-3 py-3 cursor-pointer
                                  hover:border-primary
                                  transition-colors">

                        <input type="checkbox"
                               name="importance"
                               value="1"
                               @checked(old('importance', $task->importance))
                               class="w-5 h-5 accent-primary cursor-pointer">

                        <span class="text-sm font-medium text-content">
                            Важность
                        </span>

                    </label>

                    @error('importance')
                        <p class="text-sm text-danger mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <div>

                    <input type="hidden" name="urgency" value="0">

                    <label class="flex items-center gap-3
                                  bg-background border border-border
                                  rounded-lg px-3 py-3 cursor-pointer
                                  hover:border-primary
                                  transition-colors">

                        <input type="checkbox"
                               name="urgency"
                               value="1"
                               @checked(old('urgency', $task->urgency))
                               class="w-5 h-5 accent-primary cursor-pointer">

                        <span class="text-sm font-medium text-content">
                            Срочность
                        </span>

                    </label>

                    @error('urgency')
                        <p class="text-sm text-danger mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

            </div>

            {{-- Даты --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <div>

                    <label for="date_start"
                           class="block text-sm font-medium text-content mb-2">
                        Дата начала
                    </label>

                    <input type="date"
                           id="date_start"
                           name="date_start"
                           value="{{ old('date_start', $task->date_start) }}"
                           class="w-full px-3 py-2 bg-surface
                                  text-content border rounded-lg
                                  outline-none focus:ring-2
                                  focus:ring-primary/20
                                  focus:border-primary transition-colors
                                  @error('date_start')
                                      border-danger
                                  @else
                                      border-border
                                  @enderror">

                    @error('date_start')
                        <p class="text-sm text-danger mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <div>

                    <label for="date_end"
                           class="block text-sm font-medium text-content mb-2">
                        Дедлайн
                    </label>

                    <input type="date"
                           id="date_end"
                           name="date_end"
                           value="{{ old('date_end', $task->date_end) }}"
                           class="w-full px-3 py-2 bg-surface
                                  text-content border rounded-lg
                                  outline-none focus:ring-2
                                  focus:ring-primary/20
                                  focus:border-primary transition-colors
                                  @error('date_end')
                                      border-danger
                                  @else
                                      border-border
                                  @enderror">

                    @error('date_end')
                        <p class="text-sm text-danger mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

            </div>

            {{-- Кнопки управления --}}
            <div class="flex flex-col sm:flex-row gap-3
                        pt-5 border-t border-border">

                <a href="{{ url('task') }}"
                   class="flex-1 flex items-center justify-center
                          bg-surface border border-border rounded-lg
                          text-content font-medium px-4 py-3
                          hover:bg-background transition-colors">

                    Отмена

                </a>

                <button type="submit"
                        class="flex-[2] flex items-center justify-center
                               gap-2 bg-primary hover:bg-primary-hover
                               text-on-primary font-medium rounded-lg
                               px-4 py-3 transition-colors cursor-pointer">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-5 h-5"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.5"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h12l4 4v12a2 2 0 0 1-2 2z"/>
                        <path d="M17 21v-8H7v8"/>
                        <path d="M7 3v5h10"/>

                    </svg>

                    Сохранить изменения

                </button>

            </div>

        </form>

    </div>

</div>

@endsection
