<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body style="background: url('{{ asset('images/photo_2026-04-27_17-35-12.jpg') }}') no-repeat center/cover;">
    <div class="min-h-screen flex items-center justify-center bg-transparent">
        

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-transparent shadow-none">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
