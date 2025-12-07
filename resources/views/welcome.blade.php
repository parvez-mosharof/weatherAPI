<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    <!-- Vite Styles -->
    @vite('resources/css/app.css')
</head>
<body class="antialiased bg-gray-100 min-h-screen flex items-center justify-center">

    @if (Route::has('login'))
        <div class="sm:fixed sm:top-0 sm:right-0 p-6 text-right z-10">
            @auth
                <a href="{{ url('/dashboard') }}" class="font-semibold text-gray-600 hover:text-gray-900 focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="font-semibold text-gray-600 hover:text-gray-900 focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">
                    Log in
                </a>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="ml-4 font-semibold text-gray-600 hover:text-gray-900 focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">
                        Register
                    </a>
                @endif
            @endauth
        </div>
    @endif

    <div class="text-center">
        <h1 class="text-5xl font-bold mb-4">WELCOME!!!</h1>
        <h3 class="text-xl mb-2">This is a simple website created with Laravel & Jetstream.</h3>
        <h3 class="text-lg">Please log in to your web application.</h3>
    </div>

    <!-- Vite Scripts -->
    @vite('resources/js/app.js')
</body>
</html>
