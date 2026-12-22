<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SiRental') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-ink bg-gray-50 antialiased">
        <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8">
            <div class="mb-6">
                <a href="/" class="text-3xl font-bold text-navy tracking-tight transition duration-200 ease-out hover:text-royal">
                    {{ config('app.name', 'SiRental') }}
                </a>
            </div>

            <div class="w-full sm:max-w-md px-6 py-8 bg-white border border-gray-200 rounded-2xl shadow-sm fade-slide-in">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
