<!DOCTYPE html>
<html lang="en" data-theme="{{ Auth::user()?->theme ?? 'light' }}">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Task Manager</title>

        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
        <link rel="stylesheet" href="{{ asset('css/themes.css') }}">

        <style type="text/tailwindcss">
            @@theme inline {
                --color-primary: var(--theme-primary);
                --color-primary-hover: var(--theme-primary-hover);
                --color-background: var(--theme-background);
                --color-surface: var(--theme-surface);
                --color-content: var(--theme-content);
                --color-muted: var(--theme-muted);
                --color-border: var(--theme-border);
                --color-on-primary: var(--theme-on-primary);

                --color-success: var(--theme-success);
                --color-success-soft: var(--theme-success-soft);

                --color-danger: var(--theme-danger);
                --color-danger-hover: var(--theme-danger-hover);
                --color-danger-soft: var(--theme-danger-soft);

                --color-warning: var(--theme-warning);
                --color-warning-soft: var(--theme-warning-soft);

                --color-info: var(--theme-info);
                --color-info-soft: var(--theme-info-soft);
            }
        </style>
    </head>
    <body class="flex flex-col min-h-screen
                 bg-background text-content transition-colors">
        @include('login')

        @include('error')

        <main class="flex-1">
            @section('content')

            @show
        </main>

        @include('footer')
    </body>
</html>
