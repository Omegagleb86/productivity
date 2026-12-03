<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>609-42</title>
    </head>
    <body>
        <div class="container mx-auto px-4 mt-4">
            @error('email')
                <div class="bg-yellow-100 text-yellow-800 p-4 rounded-lg mb-3">
                    {{ $message }}
                </div>
            @enderror

            @error('password')
                <div class="bg-yellow-100 text-yellow-800 p-4 rounded-lg mb-3">
                    {{ $message }}
                </div>
            @enderror

            @error('error')
                <div class="bg-yellow-100 text-yellow-800 p-4 rounded-lg mb-3">
                    {{ $message }}
                </div>
                <a href="{{ url()->previous() }}"
                class="inline-flex items-center gap-2 bg-gray-200 hover:bg-gray-200
                    text-gray-700 font-medium px-4 py-2 rounded-lg transition-colors">
                    <span>&larr;</span>
                    Назад
                </a>
            @enderror

            @error('success')
                <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-3">
                    {{ $message }}
                </div>
            @enderror

            @error('information')
                <div class="bg-blue-100 text-blue-800 p-4 rounded-lg mb-3">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </body>
</html>
