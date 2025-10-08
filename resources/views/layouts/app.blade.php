<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Notepad App') }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <script src="{{ mix('js/app.js') }}" defer></script>
</head>

<body class="font-sans bg-gray-50 text-gray-800 antialiased">
    <div class="min-h-screen flex flex-col">
        {{-- Navbar --}}
        @include('layouts.navigation')

        {{-- Header --}}
        @if (isset($header))
            <header class="bg-white/80 backdrop-blur-sm shadow-sm border-b border-gray-100">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex items-center justify-between">
                    {{ $header }}
                </div>
            </header>
        @endif

        {{-- Flash message global --}}
        @if (session('success') || session('error'))
            <div class="max-w-4xl mx-auto mt-4 px-4">
                <div class="{{ session('success') ? 'bg-green-50 border-green-400 text-green-700' : 'bg-red-50 border-red-400 text-red-700' }} border rounded-lg px-4 py-3 shadow-sm">
                    {{ session('success') ?? session('error') }}
                </div>
            </div>
        @endif

        {{-- Main content --}}
        <main class="flex-1 transition-all duration-200 ease-out">
            {{ $slot }}
        </main>

        {{-- Footer --}}
        <footer class="mt-12 py-6 text-center text-sm text-gray-500 border-t border-gray-200">
            © {{ date('Y') }} — <span class="font-semibold">{{ config('app.name', 'Notepad App') }}</span>. All rights reserved.
        </footer>
    </div>
</body>
</html>
