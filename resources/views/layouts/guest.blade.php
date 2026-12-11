<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Ruang Rona') }}</title>

        <link rel="shortcut icon" href="{{ asset('assets/landing/img/logo-ruang-rona.png') }}" type="image/x-icon">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-surface font-sans text-gray-800 antialiased">
        <div class="flex min-h-screen">
            {{-- Brand panel --}}
            <div class="relative hidden w-1/2 flex-col justify-between overflow-hidden bg-gradient-to-br from-primary-900 via-primary-800 to-primary-700 p-12 text-white lg:flex">
                <div class="pointer-events-none absolute -right-16 -top-16 h-72 w-72 rounded-full bg-white/10"></div>
                <div class="pointer-events-none absolute -bottom-24 -left-10 h-80 w-80 rounded-full bg-white/5"></div>

                <a href="{{ route('home') }}" class="relative flex items-center gap-3">
                    <img src="{{ asset('assets/landing/img/logo-ruang-rona.png') }}" alt="Ruang Rona" class="h-10 w-10 object-contain">
                    <span class="text-xl font-bold">Ruang Rona</span>
                </a>

                <div class="relative max-w-md">
                    <h1 class="text-3xl font-bold leading-tight sm:text-4xl">Abadikan momen terbaikmu bersama kami.</h1>
                    <p class="mt-4 text-white/80">Masuk ke akunmu untuk memesan paket foto dan memantau status pesanan dengan mudah.</p>

                    <ul class="mt-8 space-y-3 text-sm text-white/90">
                        @foreach (['Booking paket foto secara online', 'Pantau status pesanan real-time', 'Kelola profil dan bukti pembayaran'] as $item)
                            <li class="flex items-center gap-3">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-white/20">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                {{ $item }}
                            </li>
                        @endforeach
                    </ul>
                </div>

                <p class="relative text-sm text-white/60">&copy; {{ date('Y') }} Ruang Rona. Studio foto profesional Jakarta Timur.</p>
            </div>

            {{-- Form panel --}}
            <div class="flex w-full flex-col justify-center px-6 py-10 sm:px-12 lg:w-1/2 lg:px-16">
                <a href="{{ route('home') }}" class="mb-8 flex items-center justify-center gap-3 lg:hidden">
                    <img src="{{ asset('assets/landing/img/logo-ruang-rona.png') }}" alt="Ruang Rona" class="h-10 w-10 object-contain">
                    <span class="text-xl font-bold text-gray-900">Ruang Rona</span>
                </a>

                <div class="mx-auto w-full max-w-md">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
