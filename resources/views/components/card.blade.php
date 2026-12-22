@props(['title'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <title>{{ $title }} - {{ config('app.name') }}</title>

        @fonts
        @vite('resources/css/app.css')
    </head>
    <body class="flex min-h-screen items-center justify-center bg-neutral-50 p-4 text-neutral-900 dark:bg-neutral-950 dark:text-neutral-100">
        <main class="w-full max-w-md space-y-6 rounded-xl border border-neutral-200 bg-white p-8 shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
            <h1 class="text-center text-xl font-semibold">{{ $title }}</h1>

            {{ $slot }}
        </main>
    </body>
</html>
