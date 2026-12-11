@extends('layouts.public')

@section('title', 'Tentang Kami')
@section('meta_description', 'Kenali Ruang Rona, studio foto profesional di Jakarta Timur dengan pengalaman 5 tahun.')

@section('content')
    <section class="border-b border-gray-100 bg-gradient-to-b from-primary-50/70 to-white">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <nav class="flex items-center gap-2 text-sm text-gray-500">
                <a href="{{ route('home') }}" class="hover:text-primary-600">Beranda</a>
                <span>/</span>
                <span class="font-medium text-gray-700">Tentang Kami</span>
            </nav>
            <h1 class="mt-4 max-w-3xl text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl">Cerita di balik Ruang Rona</h1>
            <p class="mt-4 max-w-2xl text-lg text-gray-500">Studio foto profesional yang berkomitmen mengabadikan setiap momen berharga dengan kualitas terbaik.</p>
        </div>
    </section>

    <section class="bg-white py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-2">
                <div class="overflow-hidden rounded-3xl border border-gray-100 shadow-card">
                    <img src="{{ asset('assets/landing/img/about.jpg') }}" alt="Ruang Rona" class="h-[400px] w-full object-cover">
                </div>
                <div>
                    <span class="text-sm font-semibold uppercase tracking-wider text-primary-600">Tentang Kami</span>
                    <h2 class="mt-2 text-3xl font-bold text-gray-900 sm:text-4xl">Studio foto profesional di Jakarta Timur</h2>
                    <p class="mt-5 text-gray-500">
                        Ruang Rona berdiri sejak 2020 dan berfokus pada layanan fotografi profesional. Kami percaya setiap momen berharga berhak diabadikan dengan kualitas terbaik.
                    </p>
                    <p class="mt-4 text-gray-500">
                        Didukung peralatan modern dan fotografer berpengalaman, kami melayani sesi foto studio maupun outdoor untuk prewedding, keluarga, wisuda, produk, dan portrait profesional.
                    </p>

                    <div class="mt-8 grid grid-cols-2 gap-4">
                        @foreach ([['5+', 'Tahun Pengalaman'], ['1.200+', 'Pelanggan Puas'], ['6', 'Jenis Layanan'], ['4.9/5', 'Rating']] as $stat)
                            <div class="rounded-2xl border border-gray-100 bg-gray-50/70 p-4">
                                <p class="text-2xl font-extrabold text-primary-600">{{ $stat[0] }}</p>
                                <p class="mt-1 text-sm text-gray-500">{{ $stat[1] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-gray-50/70 py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <span class="text-sm font-semibold uppercase tracking-wider text-primary-600">Nilai Kami</span>
                <h2 class="mt-2 text-3xl font-bold text-gray-900 sm:text-4xl">Kenapa memilih Ruang Rona?</h2>
            </div>

            <div class="mt-14 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @php
                    $values = [
                        ['Hasil Berkualitas', 'Editing profesional dan detail pada setiap hasil foto.'],
                        ['Tim Berpengalaman', 'Fotografer yang ramah dan memahami kebutuhan pelanggan.'],
                        ['Peralatan Modern', 'Kamera dan lighting terkini untuk hasil maksimal.'],
                        ['Proses Mudah', 'Booking online, pantau status, dan upload bukti pembayaran.'],
                        ['Lokasi Fleksibel', 'Sesi di studio atau outdoor sesuai keinginanmu.'],
                        ['Harga Terjangkau', 'Paket lengkap dengan harga bersaing.'],
                    ];
                @endphp

                @foreach ($values as $value)
                    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-card">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-primary-50 text-primary-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <h3 class="mt-4 font-semibold text-gray-900">{{ $value[0] }}</h3>
                        <p class="mt-2 text-sm text-gray-500">{{ $value[1] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-white py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-primary-700 to-primary-500 px-8 py-14 text-center text-white sm:px-16">
                <h2 class="text-3xl font-bold sm:text-4xl">Mulai sesi fotomu hari ini</h2>
                <p class="mx-auto mt-4 max-w-xl text-white/80">Pilih paket favoritmu dan booking sekarang.</p>
                <a href="{{ route('products.index') }}" class="mt-8 inline-flex items-center gap-2 rounded-xl bg-white px-6 py-3 text-base font-semibold text-primary-600 shadow-sm transition hover:bg-white/90">
                    Lihat Paket Foto
                </a>
            </div>
        </div>
    </section>
@endsection
