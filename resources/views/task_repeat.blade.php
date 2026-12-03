@extends('layout')

@section('content')

<div class="max-w-3xl mx-auto px-4 py-8">

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-content">
            Повторение задачи
        </h1>

        <p class="mt-2 text-muted">
            Настройте расписание повторения задачи
        </p>
    </div>

    <div class="bg-surface rounded-xl border
                border-border shadow-sm p-6">

        {{-- Информация об исходной задаче --}}
        <div class="bg-background border border-border
                    rounded-lg p-4 mb-6">

            <p class="text-sm text-muted">
                Исходная задача
            </p>

            <h2 class="text-xl font-semibold text-content">
                {{ $task->name }}
            </h2>

            <p class="mt-2 text-sm text-muted">
                Дата начала: {{ $task->date_start }}
            </p>

            <p class="text-sm text-muted">
                Дедлайн: {{ $task->date_end ?? 'Не установлен' }}
            </p>

        </div>

        <form action="{{ route('task.repeat.store', $task->id) }}"
              method="POST">

            @csrf

            {{-- Дни недели --}}
            <div class="mb-6">

                <label class="block text-sm font-semibold text-content mb-3">
                    Дни повторения
                </label>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">

                    @foreach([
                        1 => 'Понедельник',
                        2 => 'Вторник',
                        3 => 'Среда',
                        4 => 'Четверг',
                        5 => 'Пятница',
                        6 => 'Суббота',
                        7 => 'Воскресенье'
                    ] as $value => $day)

                        <label class="flex items-center gap-2 p-3
                                      bg-surface border border-border
                                      rounded-lg cursor-pointer
                                      hover:bg-background
                                      has-[:checked]:border-primary
                                      has-[:checked]:bg-primary/10
                                      transition-colors">

                            <input type="checkbox"
                                   name="days[]"
                                   value="{{ $value }}"
                                   @checked(in_array($value, old('days', [])))
                                   class="w-4 h-4 accent-primary">

                            <span class="text-sm text-content">
                                {{ $day }}
                            </span>

                        </label>

                    @endforeach

                </div>

                @error('days')
                    <p class="mt-2 text-sm text-danger">
                        {{ $message }}
                    </p>
                @enderror

                @error('days.*')
                    <p class="mt-2 text-sm text-danger">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            {{-- Количество недель --}}
            <div class="mb-6">

                <label for="weeks"
                       class="block text-sm font-semibold text-content mb-2">
                    Количество недель
                </label>

                <input type="number"
                       id="weeks"
                       name="weeks"
                       min="1"
                       max="100"
                       value="{{ old('weeks', 1) }}"
                       required
                       class="w-full px-4 py-3
                              bg-surface text-content
                              border rounded-lg outline-none
                              focus:ring-2 focus:ring-primary/20
                              focus:border-primary transition-colors
                              @error('weeks')
                                  border-danger
                              @else
                                  border-border
                              @enderror">

                @error('weeks')
                    <p class="mt-2 text-sm text-danger">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            {{-- Количество задач --}}
            <div class="bg-background border border-border
                        rounded-lg p-4 mb-6">

                <p class="text-sm text-muted">
                    Количество задач в серии
                </p>

                <p id="task-count"
                   class="text-3xl font-bold text-content mt-1">
                    1
                </p>

                <p class="text-sm text-muted mt-1">
                    Максимум 100 задач, включая исходную
                </p>

                <p id="limit-error"
                   class="hidden text-sm text-danger mt-2">
                    Превышено максимальное количество задач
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
                        id="submit-button"
                        class="px-5 py-3 bg-primary text-on-primary
                               font-medium rounded-lg
                               hover:bg-primary-hover
                               transition-colors cursor-pointer
                               disabled:opacity-50
                               disabled:cursor-not-allowed">

                    Создать повторения

                </button>

            </div>

        </form>

    </div>

</div>

<script>
    const days = document.querySelectorAll('input[name="days[]"]');
    const weeks = document.getElementById('weeks');
    const taskCount = document.getElementById('task-count');
    const limitError = document.getElementById('limit-error');
    const submitButton = document.getElementById('submit-button');

    const startDate = new Date(
        @json($task->date_start) + 'T00:00:00Z'
    );

    function updateCount() {
        const selectedDays = Array.from(days)
            .filter(day => day.checked)
            .map(day => Number(day.value));

        const weekCount = Number(weeks.value);

        const valid = selectedDays.length > 0
            && Number.isInteger(weekCount)
            && weekCount >= 1
            && weekCount <= 100;

        let total = 1;

        if (valid) {
            for (let i = 1; i < weekCount * 7; i++) {
                const date = new Date(startDate);

                date.setUTCDate(date.getUTCDate() + i);

                const day = date.getUTCDay() || 7;

                if (selectedDays.includes(day)) {
                    total++;
                }
            }
        }

        taskCount.textContent = total;

        limitError.classList.toggle('hidden', total <= 100);

        taskCount.classList.toggle('text-danger', total > 100);
        taskCount.classList.toggle('text-content', total <= 100);

        submitButton.disabled = !valid || total > 100;
    }

    days.forEach(day => {
        day.addEventListener('change', updateCount);
    });

    weeks.addEventListener('input', updateCount);

    updateCount();
</script>

@endsection
