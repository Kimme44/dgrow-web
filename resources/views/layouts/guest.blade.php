<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'DGROW Community') }} - Login</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-slate-50 px-4">
            <div class="mb-6 text-center">
                <a href="{{ route('home') }}" class="inline-flex flex-col items-center gap-2">
                    <img src="{{ asset('images/Logo-Navy.png') }}"
                                    alt="DGROW Logo"
                                    style="height: 350px; width: auto;"
                                    class="mix-blend-multiply">
                </a>
            </div>

            <div class="w-full sm:max-w-md px-6 py-6 bg-white border border-slate-200 shadow-sm overflow-hidden rounded-2xl">
                {{ $slot }}
            </div>

            <div class="mt-6 text-center">
                <a href="{{ route('home') }}" class="text-xs text-slate-500 hover:text-[#082454] transition">
                    &larr; Kembali ke Halaman Profil DGROW
                </a>
            </div>
        </div>
    </body>
</html>