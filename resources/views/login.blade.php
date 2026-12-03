<!DOCTYPE html>
<html lang="ru"
      data-theme="{{ Auth::user()?->theme ?? 'bearded-theme-arc' }}">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>609-42</title>

        <link rel="stylesheet" href="{{ asset('css/themes.css') }}">
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

        <style>
            .is-invalid {
                color: var(--theme-danger);
            }
        </style>
    </head>
    <body class="bg-background text-content">
        <header class="bg-surface text-content
                       border-b border-border shadow-md">
            <div class="container mx-auto px-6 py-4
                        flex flex-wrap items-center
                        justify-between gap-4">
                <a href="{{ url('task') }}"
                   class="text-xl font-bold text-content
                          hover:text-primary transition-colors">
                    Task Manager
                </a>
                @if (Auth::user())
                    @php
                        $themeGroups = [
                            'Arc' => [
                                'arc' => 'Arc',
                                'arc-eolstorm' => 'Arc EolStorm',
                                'arc-blueberry' => 'Arc Blueberry',
                                'arc-eggplant' => 'Arc Eggplant',
                                'arc-reversed' => 'Arc Reversed',
                            ],
                            'Oceanic' => [
                                'oceanic' => 'Oceanic',
                                'oceanic-reversed' => 'Oceanic Reversed',
                            ],
                            'Solarized' => [
                                'solarized-dark' => 'Solarized',
                                'solarized-light' => 'Solarized Light',
                                'solarized-reversed' => 'Solarized Reversed',
                            ],
                            'Black &' => [
                                'black-amethyst' => 'Black & Amethyst',
                                'black-amethyst-soft' => 'Black & Amethyst Soft',
                                'black-diamond' => 'Black & Diamond',
                                'black-diamond-soft' => 'Black & Diamond Soft',
                                'black-emerald' => 'Black & Emerald',
                                'black-emerald-soft' => 'Black & Emerald Soft',
                                'black-gold' => 'Black & Gold',
                                'black-gold-soft' => 'Black & Gold Soft',
                                'black-ruby' => 'Black & Ruby',
                                'black-ruby-soft' => 'Black & Ruby Soft',
                            ],
                            'Stained' => [
                                'stained-purple' => 'Stained Purple',
                                'stained-blue' => 'Stained Blue',
                            ],
                            'Vivid' => [
                                'vivid-purple' => 'Vivid Purple',
                                'vivid-black' => 'Vivid Black',
                                'vivid-light' => 'Vivid Light',
                            ],
                            'Monokai' => [
                                'monokai-terra' => 'Monokai Terra',
                                'monokai-metallian' => 'Monokai Metallian',
                                'monokai-stone' => 'Monokai Stone',
                                'monokai-black' => 'Monokai Black',
                                'monokai-reversed' => 'Monokai Reversed',
                            ],
                            'Coffee' => [
                                'coffee' => 'Coffee',
                                'coffee-reversed' => 'Coffee Reversed',
                                'coffee-cream' => 'Coffee Cream',
                            ],
                            'Другие' => [
                                'earth' => 'Earth',
                                'void' => 'Void',
                                'altica' => 'Altica',
                                'classics-anthracite' => 'Anthracite',
                                'classics-light' => 'Light',
                            ],
                            'feat.' => [
                                'feat-will' => 'feat. Will',
                                'feat-gold-d-raynh' => 'feat. Gold D Raynh',
                                'feat-gold-d-raynh-light' => 'feat. Mintshake D Raynh',
                                'feat-mellejulie' => 'feat. Melle Julie',
                                'feat-mellejulie-light' => 'feat. Melle Julie Light',
                                'feat-webdevcody' => 'feat. WebDevCody',
                            ],
                            'Surprising' => [
                                'surprising-eggplant' => 'Surprising Eggplant',
                                'surprising-blueberry' => 'Surprising Blueberry',
                                'surprising-watermelon' => 'Surprising Watermelon',
                            ],
                            'HC' => [
                                'hc-ebony' => 'HC Ebony',
                                'hc-midnightvoid' => 'HC Midnight Void',
                                'hc-flurry' => 'HC Flurry',
                                'hc-wonderland-wood' => 'HC Wonderland Wood',
                                'hc-brewing-storm' => 'HC Brewing Storm',
                                'hc-minuit' => 'HC Minuit',
                                'hc-chocolate-espresso' => 'HC Chocolate Espresso',
                            ],
                            'Milkshake' => [
                                'milkshake-raspberry' => 'Milkshake Raspberry',
                                'milkshake-blueberry' => 'Milkshake Blueberry',
                                'milkshake-mango' => 'Milkshake Mango',
                                'milkshake-mint' => 'Milkshake Mint',
                                'milkshake-vanilla' => 'Milkshake Vanilla Banana',
                            ],
                            'Aquarelle' => [
                                'aquarelle-cymbidium' => 'Aquarelle Cymbidium',
                                'aquarelle-hydrangea' => 'Aquarelle Hydrangea',
                                'aquarelle-lilac' => 'Aquarelle Lilac',
                            ],
                            'Экспериментальные' => [
                                'themanopia' => 'Themanopia (Experimental)',
                                'oled' => 'OLED (Experimental)',
                            ],
                        ];
                        $themeIds = array_map(
                            fn ($slug) => 'bearded-theme-' . $slug,
                            array_keys(
                                array_merge(...array_values($themeGroups))
                            )
                        );
                        $savedTheme = Auth::user()->theme;
                        $selectedTheme = old('theme', $savedTheme);
                        if (!in_array($selectedTheme, $themeIds, true)) {
                            $selectedTheme = $savedTheme;
                        }
                    @endphp
                    <div class="flex flex-wrap items-center gap-4">
                        {{-- Форма выбора темы --}}
                        <form action="{{ route('user.theme') }}"
                              method="POST"
                              class="flex flex-wrap items-center gap-2">
                            @csrf
                            @method('PATCH')

                            <select name="theme"
                                    required
                                    aria-label="Тема оформления"
                                    class="max-w-64 px-4 py-2
                                           rounded-lg
                                           bg-background text-content
                                           border border-border
                                           outline-none
                                           focus:border-primary
                                           focus:ring-2
                                           focus:ring-primary/20
                                           transition-colors
                                           cursor-pointer">

                                <option value=""
                                        disabled
                                        @selected(!in_array($selectedTheme, $themeIds, true))>
                                    Выберите тему Bearded
                                </option>
                                @foreach ($themeGroups as $family => $themes)
                                    <optgroup label="{{ $family }}"
                                              class="bg-surface text-content">
                                        @foreach ($themes as $slug => $label)
                                            @php
                                                $id = 'bearded-theme-' . $slug;
                                            @endphp
                                            <option value="{{ $id }}"
                                                    @selected($selectedTheme === $id)>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            <button type="submit"
                                    class="px-4 py-2 rounded-lg
                                           bg-primary text-on-primary
                                           hover:bg-primary-hover
                                           font-medium
                                           transition-colors
                                           cursor-pointer">
                                Применить
                            </button>
                        </form>
                        {{-- Разделитель --}}
                        <div class="hidden sm:block
                                    h-8 w-px bg-border">
                        </div>
                        {{-- Информация о пользователе --}}
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full
                                        bg-primary/15 text-content
                                        flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="w-5 h-5"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <circle cx="12" cy="8" r="5"/>
                                    <path d="M20 21v-2a7 7 0 0 0-7-7h-2
                                             a7 7 0 0 0-7 7v2"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-content">
                                    {{ Auth::user()->name }}
                                </p>
                                <p class="text-xs text-muted">
                                    {{ Auth::user()->email }}
                                </p>
                            </div>
                        </div>
                        {{-- Выход из аккаунта --}}
                        <a href="{{ url('logout') }}"
                           class="flex items-center justify-center gap-2
                                  px-4 py-2 rounded-lg
                                  bg-danger-soft text-danger
                                  border border-danger/20
                                  hover:bg-danger/20
                                  font-medium
                                  transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-5 h-5"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
                                <path d="M10 17l5-5-5-5"/>
                                <path d="M15 12H3"/>
                                <path d="M12 3h7a2 2 0 0 1 2 2v14
                                         a2 2 0 0 1-2 2h-7"/>
                            </svg>
                            Выйти
                        </a>
                    </div>
                @else
                    {{-- Полноэкранная страница входа --}}
                    <div class="fixed inset-0 z-50
                                bg-slate-950 text-slate-100
                                flex flex-col items-center
                                px-4 py-8 overflow-y-auto">
                        <div class="w-full max-w-md my-auto">
                            {{-- Логотип --}}
                            <div class="flex flex-col items-center mb-8">
                                <div class="w-16 h-16
                                            bg-indigo-600 text-white
                                            rounded-2xl flex items-center
                                            justify-center mb-4
                                            shadow-lg shadow-indigo-600/20">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="w-9 h-9"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="m3 6 2 2 4-4"/>
                                        <path d="M12 6h9"/>
                                        <path d="m3 12 2 2 4-4"/>
                                        <path d="M12 12h9"/>
                                        <path d="m3 18 2 2 4-4"/>
                                        <path d="M12 18h9"/>
                                    </svg>
                                </div>
                                <h1 class="text-3xl font-bold text-slate-100
                                        tracking-tight">
                                    Task Manager
                                </h1>
                                <p class="text-sm text-slate-400 mt-2">
                                    Personal Productivity
                                </p>
                            </div>
                            {{-- Карточка авторизации --}}
                            <div class="w-full bg-slate-900
                                        rounded-2xl shadow-2xl
                                        border border-slate-800
                                        p-6 sm:p-8">
                                <h2 class="text-2xl font-semibold text-slate-100">
                                    Вход в систему
                                </h2>
                                <p class="text-sm text-slate-400 mt-2 mb-6">
                                    Войдите, чтобы продолжить работу.
                                </p>
                                {{-- Общая ошибка авторизации --}}
                                @error('error')

                                    <div class="bg-red-950/50 text-red-400
                                                border border-red-900
                                                rounded-lg p-3 mb-5 text-sm">
                                        {{ $message }}
                                    </div>
                                @enderror
                                {{-- Форма авторизации --}}
                                <form method="POST"
                                    action="{{ url('auth') }}"
                                    class="space-y-5">

                                    @csrf
                                    {{-- Электронная почта --}}
                                    <div>
                                        <label for="email"
                                            class="block text-sm font-medium
                                                    text-slate-300 mb-2">
                                            Электронная почта
                                        </label>
                                        <input type="text"
                                            id="email"
                                            name="email"
                                            value="{{ old('email') }}"
                                            placeholder="name@example.com"
                                            autocomplete="email"
                                            class="w-full h-12 px-4
                                                    bg-slate-950 text-slate-100
                                                    placeholder:text-slate-500
                                                    border rounded-lg
                                                    outline-none
                                                    focus:border-indigo-500
                                                    focus:ring-2
                                                    focus:ring-indigo-500/20
                                                    transition-colors
                                                    @error('email')
                                                        border-red-500
                                                    @else
                                                        border-slate-700
                                                    @enderror">
                                        @error('email')
                                            <p class="text-red-400 text-sm mt-2">
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>
                                    {{-- Пароль --}}
                                    <div>
                                        <label for="password"
                                            class="block text-sm font-medium
                                                    text-slate-300 mb-2">
                                            Пароль
                                        </label>
                                        <input type="password"
                                            id="password"
                                            name="password"
                                            placeholder="Введите пароль"
                                            autocomplete="current-password"
                                            class="w-full h-12 px-4
                                                    bg-slate-950 text-slate-100
                                                    placeholder:text-slate-500
                                                    border rounded-lg
                                                    outline-none
                                                    focus:border-indigo-500
                                                    focus:ring-2
                                                    focus:ring-indigo-500/20
                                                    transition-colors
                                                    @error('password')
                                                        border-red-500
                                                    @else
                                                        border-slate-700
                                                    @enderror">
                                        @error('password')
                                            <p class="text-red-400 text-sm mt-2">
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>
                                    {{-- Кнопка входа --}}
                                    <button type="submit"
                                            class="w-full h-12
                                                bg-indigo-600 text-white
                                                hover:bg-indigo-500
                                                active:bg-indigo-700
                                                font-semibold rounded-lg
                                                shadow-lg shadow-indigo-600/10
                                                transition-colors
                                                cursor-pointer
                                                focus:outline-none
                                                focus:ring-2
                                                focus:ring-indigo-500
                                                focus:ring-offset-2
                                                focus:ring-offset-slate-900">
                                        Войти в систему
                                    </button>
                                </form>
                            </div>
                            {{-- Подвал --}}
                            <p class="mt-8 text-sm text-slate-500 text-center">
                                &copy; {{ date('Y') }} Task Manager · 609-42
                            </p>
                        </div>
                    </div>
                @endif
            </div>
        </header>
    </body>
</html>
