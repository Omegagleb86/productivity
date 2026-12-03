@extends('layout')

@section('content')

<div class="max-w-xl mx-auto my-8 px-4">
    <div class="bg-surface border border-border
                rounded-xl shadow-md p-8">

        <h2 class="text-2xl font-bold text-content mb-6">
            Добавление задачи
        </h2>

        <form method="post"
              action="{{ url('task') }}"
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
                       value="{{ old('name') }}"
                       class="w-full bg-surface text-content
                              border rounded-lg px-3 py-2
                              outline-none focus:ring-2
                              focus:ring-primary/20
                              focus:border-primary transition-colors
                              @error('name')
                                  border-danger
                              @else
                                  border-border
                              @enderror">

                @error('name')
                    <div class="text-danger text-sm mt-1">
                        {{ $message }}
                    </div>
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
                        class="w-full bg-surface text-content
                               border rounded-lg px-3 py-2
                               outline-none focus:ring-2
                               focus:ring-primary/20
                               focus:border-primary transition-colors
                               @error('category_id')
                                   border-danger
                               @else
                                   border-border
                               @enderror">

                    <option value="" hidden>
                        Выберите категорию
                    </option>

                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected(old('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach

                </select>

                @error('category_id')
                    <div class="text-danger text-sm mt-1">
                        {{ $message }}
                    </div>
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
                        class="w-full bg-surface text-content
                               border rounded-lg px-3 py-2
                               outline-none focus:ring-2
                               focus:ring-primary/20
                               focus:border-primary transition-colors
                               @error('status')
                                   border-danger
                               @else
                                   border-border
                               @enderror">

                    <option value="" hidden>
                        Выберите статус
                    </option>

                    @foreach ([0 => 'Не начато', 1 => 'В процессе', 2 => 'Сделано'] as $status_value => $status_name)
                        <option value="{{ $status_value }}"
                            @selected((string) old('status') === (string) $status_value)>
                            {{ $status_name }}
                        </option>
                    @endforeach

                </select>

                @error('status')
                    <div class="text-danger text-sm mt-1">
                        {{ $message }}
                    </div>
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
                        class="w-full bg-surface text-content
                               border rounded-lg px-3 py-2
                               outline-none focus:ring-2
                               focus:ring-primary/20
                               focus:border-primary transition-colors
                               @error('score_points')
                                   border-danger
                               @else
                                   border-border
                               @enderror">

                    <option value="" hidden>
                        Выберите сложность
                    </option>

                    @foreach ([1, 2, 3, 5, 8, 13, 21] as $point)
                        <option value="{{ $point }}"
                            @selected(old('score_points') == $point)>
                            {{ $point }}
                        </option>
                    @endforeach

                </select>

                @error('score_points')
                    <div class="text-danger text-sm mt-1">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- Важность и срочность --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <div class="bg-background rounded-lg
                            border border-border p-3">

                    <label class="flex items-center gap-3 cursor-pointer">

                        <input type="checkbox"
                               name="importance"
                               value="1"
                               @checked(old('importance'))
                               class="w-5 h-5 accent-primary cursor-pointer">

                        <span class="text-sm font-medium text-content">
                            Важность
                        </span>

                    </label>

                    @error('importance')
                        <div class="text-danger text-sm mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <div class="bg-background rounded-lg
                            border border-border p-3">

                    <label class="flex items-center gap-3 cursor-pointer">

                        <input type="checkbox"
                               name="urgency"
                               value="1"
                               @checked(old('urgency'))
                               class="w-5 h-5 accent-primary cursor-pointer">

                        <span class="text-sm font-medium text-content">
                            Срочность
                        </span>

                    </label>

                    @error('urgency')
                        <div class="text-danger text-sm mt-1">
                            {{ $message }}
                        </div>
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
                           value="{{ old('date_start') }}"
                           class="w-full bg-surface text-content
                                  border rounded-lg px-3 py-2
                                  outline-none focus:ring-2
                                  focus:ring-primary/20
                                  focus:border-primary transition-colors
                                  @error('date_start')
                                      border-danger
                                  @else
                                      border-border
                                  @enderror">

                    @error('date_start')
                        <div class="text-danger text-sm mt-1">
                            {{ $message }}
                        </div>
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
                           value="{{ old('date_end') }}"
                           class="w-full bg-surface text-content
                                  border rounded-lg px-3 py-2
                                  outline-none focus:ring-2
                                  focus:ring-primary/20
                                  focus:border-primary transition-colors
                                  @error('date_end')
                                      border-danger
                                  @else
                                      border-border
                                  @enderror">

                    @error('date_end')
                        <div class="text-danger text-sm mt-1">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

            </div>

            {{-- Кнопка --}}
            <button type="submit"
                    class="w-full bg-primary
                           hover:bg-primary-hover
                           active:bg-primary-hover
                           text-on-primary font-medium
                           py-3 px-4 rounded-lg
                           transition-colors cursor-pointer">

                Добавить задачу

            </button>

        </form>

    </div>
</div>

@endsection
