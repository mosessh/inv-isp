 <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Hopahost') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Tailwind Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased bg-gradient-to-br from-indigo-600 via-blue-500 to-purple-600">
    <div class="min-h-screen flex flex-col justify-center items-center">
        
        <!-- Logo -->
        <div class="mb-6 text-center">
            <a href="/">
                <img src="{{ asset('assets/logo.png') }}" 
                     alt="Hopahost Logo" 
                     class="w-28 h-28 mx-auto animate-bounce"/>
            </a>
            <h1 class="text-white text-2xl font-bold mt-3 tracking-wide">Welcome to HopaHost</h1>
            <p class="text-indigo-100 text-sm">Secure Hosting • Smart Access</p>
        </div>

        <!-- Card -->
        <div class="w-full sm:max-w-md px-6 py-8 bg-white shadow-2xl rounded-xl border border-gray-100">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
