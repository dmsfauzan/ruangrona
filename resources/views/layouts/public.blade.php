<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Studio Foto Profesional Jakarta Timur') | {{ config('app.name', 'Ruang Rona') }}</title>
    <meta name="description" content="@yield('meta_description', 'Ruang Rona adalah studio foto profesional di Jakarta Timur yang melayani foto prewedding, keluarga, wisuda, produk, dan portrait.')">

    <link rel="shortcut icon" href="{{ asset('assets/landing/img/logo-ruang-rona.svg') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <link href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $navUser = auth()->user();
    $navFoto = $navUser && $navUser->foto_profile
        ? \Illuminate\Support\Facades\Storage::url($navUser->foto_profile)
        : asset('assets/landing/img/default-avatar.svg');

    $navLinks = [
        ['route' => 'home', 'label' => 'Beranda', 'active' => request()->routeIs('home')],
        ['route' => 'products.index', 'label' => 'Paket Foto', 'active' => request()->routeIs('products.*')],
        ['route' => 'about', 'label' => 'Tentang', 'active' => request()->routeIs('about')],
        ['route' => 'contact', 'label' => 'Kontak', 'active' => request()->routeIs('contact')],
    ];
@endphp
<body class="bg-white font-sans text-gray-800 antialiased">
    <header x-data="{ open: false }" class="sticky top-0 z-50 border-b border-gray-100 bg-white/85 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('assets/landing/img/logo-ruang-rona.svg') }}" alt="Ruang Rona" class="h-9 w-9 object-contain">
                <span class="text-lg font-bold text-gray-900">Ruang Rona</span>
            </a>

            <nav class="hidden items-center gap-1 md:flex">
                @foreach ($navLinks as $link)
                    <a href="{{ route($link['route']) }}"
                       class="rounded-lg px-3.5 py-2 text-sm font-medium transition {{ $link['active'] ? 'text-primary-600' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-2">
                @auth
                    <div class="relative hidden md:block" x-data="{ open: false }">
                        <button @click="open = !open" @click.outside="open = false"
                                class="flex items-center gap-2 rounded-full py-1 pl-1 pr-2 transition hover:bg-gray-100">
                            <img src="{{ $navFoto }}" alt="Avatar" class="h-9 w-9 rounded-full object-cover ring-2 ring-gray-100">
                            <span class="text-sm font-medium text-gray-700">{{ $navUser->name }}</span>
                            <svg class="h-4 w-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                        </button>
                        <div x-show="open" x-cloak x-transition @click.outside="open = false"
                             class="absolute right-0 mt-2 w-52 rounded-xl border border-gray-100 bg-white py-1.5 shadow-dropdown">
                            <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Dashboard</a>
                            <a href="{{ route('orders.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Status Order</a>
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Profil Saya</a>
                            <div class="my-1 border-t border-gray-100"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50">Logout</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="hidden rounded-lg px-3.5 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-100 hover:text-gray-900 sm:block">Masuk</a>
                    <a href="{{ route('register') }}" class="hidden rounded-lg bg-primary-500 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-primary-600 sm:block">Daftar</a>
                @endauth

                <button @click="open = !open" class="rounded-lg p-2 text-gray-500 hover:bg-gray-100 md:hidden">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        {{-- Mobile menu --}}
        <div x-show="open" x-cloak x-transition class="border-t border-gray-100 bg-white md:hidden">
            <div class="space-y-1 px-4 py-4">
                @foreach ($navLinks as $link)
                    <a href="{{ route($link['route']) }}"
                       class="block rounded-lg px-3 py-2 text-sm font-medium {{ $link['active'] ? 'bg-primary-50 text-primary-600' : 'text-gray-600 hover:bg-gray-100' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach

                <div class="border-t border-gray-100 pt-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">Dashboard</a>
                        <a href="{{ route('orders.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">Status Order</a>
                        <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">Profil Saya</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-red-600 hover:bg-red-50">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">Masuk</a>
                        <a href="{{ route('register') }}" class="mt-2 block rounded-lg bg-primary-500 px-3 py-2 text-center text-sm font-medium text-white">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    @if (session('status'))
        <div class="mx-auto mt-4 max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="border-t border-gray-100 bg-gray-50">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-4">
                <div>
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                        <img src="{{ asset('assets/landing/img/logo-ruang-rona.svg') }}" alt="Ruang Rona" class="h-9 w-9 object-contain">
                        <span class="text-lg font-bold text-gray-900">Ruang Rona</span>
                    </a>
                    <p class="mt-4 text-sm text-gray-500">Studio foto profesional di Jakarta Timur. Mengabadikan momen terbaikmu dengan hasil berkualitas.</p>
                    <div class="mt-5 flex gap-3">
                        @foreach (['facebook-f', 'twitter', 'instagram', 'linkedin-in'] as $social)
                            <a href="#" class="flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-500 transition hover:border-primary-200 hover:text-primary-600">
                                <i class="fab fa-{{ $social }}"></i>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h4 class="text-sm font-semibold uppercase tracking-wider text-gray-900">Navigasi</h4>
                    <ul class="mt-4 space-y-3 text-sm text-gray-500">
                        <li><a href="{{ route('home') }}" class="hover:text-primary-600">Beranda</a></li>
                        <li><a href="{{ route('products.index') }}" class="hover:text-primary-600">Paket Foto</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-primary-600">Tentang Kami</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-primary-600">Kontak</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-semibold uppercase tracking-wider text-gray-900">Kontak</h4>
                    <ul class="mt-4 space-y-3 text-sm text-gray-500">
                        <li class="flex gap-2"><i class="fa fa-map-marker-alt mt-1 text-primary-500"></i> Jakarta Timur, Indonesia</li>
                        <li class="flex gap-2"><i class="fas fa-envelope mt-1 text-primary-500"></i> <a href="mailto:halo@ruangrona.com" class="hover:text-primary-600">halo@ruangrona.com</a></li>
                        <li class="flex gap-2"><i class="fas fa-phone mt-1 text-primary-500"></i> <a href="tel:081281330073" class="hover:text-primary-600">0812-8133-0073</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-semibold uppercase tracking-wider text-gray-900">Jam Operasional</h4>
                    <ul class="mt-4 space-y-3 text-sm text-gray-500">
                        <li class="flex justify-between"><span>Senin - Kamis</span><span class="font-medium text-gray-700">09.00 - 17.00</span></li>
                        <li class="flex justify-between"><span>Jumat</span><span class="font-medium text-gray-700">Libur</span></li>
                        <li class="flex justify-between"><span>Sabtu - Minggu</span><span class="font-medium text-gray-700">09.00 - 17.00</span></li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 flex flex-col items-center justify-between gap-3 border-t border-gray-200 pt-6 text-sm text-gray-400 sm:flex-row">
                <p>&copy; {{ date('Y') }} Ruang Rona. All rights reserved.</p>
                <p>Dibangun dengan Laravel &amp; Tailwind CSS.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
