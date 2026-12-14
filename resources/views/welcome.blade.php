<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-100">
        <div class="min-h-screen flex flex-col items-center justify-center px-4">
            <x-application-logo class="w-20 h-20 fill-current text-gray-500" />

            <h1 class="mt-6 text-2xl font-semibold text-gray-800">Sistem Peminjaman Peralatan Laboratorium</h1>
            <p class="mt-2 text-gray-600 text-center">UAS - Thomas Aquinas Ryan Wisnu Adi</p>

            <div class="mt-6 flex gap-3">
                @auth
                    <a href="{{ auth()->user()->role === 'admin' ? route('dashboard') : route('transaksi.index') }}" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                        Masuk ke Aplikasi
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded hover:bg-gray-50">Register</a>
                    @endif
                @endauth
            </div>
        </div>
    </body>
</html>
