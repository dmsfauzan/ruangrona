@extends('layouts.public')

@section('title', 'Studio Foto Profesional Jakarta Timur')
@section('meta_description', 'Ruang Rona - studio foto profesional di Jakarta Timur. Layanan prewedding, keluarga, wisuda, produk, dan portrait dengan hasil berkualitas.')

@section('content')
    {{-- Hero --}}
    <section class="relative overflow-hidden bg-white">
        <div class="pointer-events-none absolute inset-x-0 top-0 h-96 bg-gradient-to-b from-primary-50/70 to-transparent"></div>
        <div class="relative mx-auto max-w-7xl px-4 pb-16 pt-16 sm:px-6 lg:px-8 lg:pb-24 lg:pt-20">
            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-2">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-primary-100 bg-primary-50 px-3.5 py-1.5 text-xs font-medium text-primary-700">
                        <span class="flex h-1.5 w-1.5 rounded-full bg-primary-500"></span>
                        Studio Foto Profesional di Jakarta Timur
                    </span>

                    <h1 class="mt-6 text-4xl font-extrabold leading-tight tracking-tight text-gray-900 sm:text-5xl lg:text-6xl">
                        Abadikan <span class="text-primary-600">momen terbaikmu</span> bersama kami.
                    </h1>

                    <p class="mt-6 max-w-xl text-lg text-gray-500">
                        Ruang Rona menyediakan layanan fotografi prewedding, keluarga, wisuda, produk, dan portrait profesional dengan peralatan modern dan tim fotografer berpengalaman.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a href="{{ route('products.index') }}" class="btn-primary px-6 py-3 text-base">
                            Booking Sekarang
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                        <a href="{{ route('about') }}" class="btn-secondary px-6 py-3 text-base">Pelajari Lebih Lanjut</a>
                    </div>

                    <div class="mt-10 flex items-center gap-4">
                        <div class="flex -space-x-3">
                            @foreach ([['AR', 'bg-primary-600'], ['BD', 'bg-accent-500'], ['CM', 'bg-sun-500 text-primary-900'], ['DN', 'bg-primary-800']] as $av)
                                <span class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-white text-xs font-bold text-white {{ $av[1] }}">{{ $av[0] }}</span>
                            @endforeach
                        </div>
                        <div>
                            <div class="flex text-amber-400">
                                @for ($i = 0; $i < 5; $i++)
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.958a1 1 0 00.95.69h4.163c.969 0 1.371 1.24.588 1.81l-3.368 2.447a1 1 0 00-.364 1.118l1.287 3.957c.3.922-.755 1.688-1.539 1.118l-3.367-2.446a1 1 0 00-1.176 0l-3.367 2.446c-.783.57-1.838-.196-1.538-1.118l1.286-3.957a1 1 0 00-.363-1.118L2.05 9.385c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.951-.69l1.286-3.958z"/></svg>
                                @endfor
                            </div>
                            <p class="text-sm text-gray-500">Dipercaya <span class="font-semibold text-gray-800">1.200+</span> pelanggan</p>
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <div class="overflow-hidden rounded-3xl border border-gray-100 shadow-xl">
                        <img src="{{ asset('assets/landing/img/Studio1.jpg') }}" alt="Ruang Rona" class="h-[420px] w-full object-cover lg:h-[520px]">
                    </div>
                    <div class="absolute -bottom-6 -left-4 hidden rounded-2xl border border-gray-100 bg-white p-4 shadow-dropdown sm:block">
                        <div class="flex items-center gap-3">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-green-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">Hasil Berkualitas</p>
                                <p class="text-xs text-gray-500">Editing profesional</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <section class="border-y border-gray-100 bg-gray-50/70">
        <div class="mx-auto grid max-w-7xl grid-cols-2 gap-8 px-4 py-12 sm:px-6 lg:grid-cols-4 lg:px-8">
            @foreach ([['5+', 'Tahun Pengalaman'], ['1.200+', 'Pelanggan Puas'], ['6', 'Jenis Layanan'], ['4.9/5', 'Rating Pelanggan']] as $stat)
                <div class="text-center">
                    <p class="text-3xl font-extrabold text-primary-600 sm:text-4xl">{{ $stat[0] }}</p>
                    <p class="mt-1 text-sm text-gray-500">{{ $stat[1] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Cara Kerja --}}
    <section class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <span class="text-sm font-semibold uppercase tracking-wider text-primary-600">Cara Kerja</span>
                <h2 class="mt-2 text-3xl font-bold text-gray-900 sm:text-4xl">Booking foto jadi mudah</h2>
                <p class="mt-4 text-gray-500">Hanya butuh beberapa langkah untuk menjadwalkan sesi pemotretanmu.</p>
            </div>

            <div class="mt-14 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @php
                    $steps = [
                        ['Pilih Paket', 'Tentukan paket foto yang sesuai kebutuhanmu.', 'camera'],
                        ['Isi Form Booking', 'Lengkapi data dan pilih tanggal pemotretan.', 'form'],
                        ['Upload Bukti Bayar', 'Transfer dan unggah bukti pembayaran.', 'upload'],
                        ['Sesi Foto', 'Nikmati sesi pemotretan bersama tim kami.', 'sparkles'],
                    ];
                @endphp

                @foreach ($steps as $i => $step)
                    <div class="relative rounded-2xl border border-gray-100 bg-white p-6 shadow-card transition hover:-translate-y-1 hover:shadow-dropdown">
                        <span class="absolute right-5 top-5 text-4xl font-extrabold text-gray-100">0{{ $i + 1 }}</span>
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary-50 text-primary-600">
                            @if ($step[2] === 'camera')
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z"/></svg>
                            @elseif ($step[2] === 'form')
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                            @elseif ($step[2] === 'upload')
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 7.5 7.5 12M12 7.5V21"/></svg>
                            @else
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/></svg>
                            @endif
                        </span>
                        <h3 class="mt-5 text-lg font-semibold text-gray-900">{{ $step[0] }}</h3>
                        <p class="mt-2 text-sm text-gray-500">{{ $step[1] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Paket --}}
    <section class="bg-gray-50/70 py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <span class="text-sm font-semibold uppercase tracking-wider text-primary-600">Paket Kami</span>
                <h2 class="mt-2 text-3xl font-bold text-gray-900 sm:text-4xl">Pilih paket favoritmu</h2>
                <p class="mt-4 text-gray-500">Berbagai pilihan paket pemotretan untuk setiap momen berharga.</p>
            </div>

            <div class="mt-14 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($products as $product)
                    <div class="group flex flex-col overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-card transition hover:-translate-y-1 hover:shadow-dropdown">
                        <div class="relative h-52 overflow-hidden">
                            <img src="{{ $product->foto_produk ? \Illuminate\Support\Facades\Storage::url($product->foto_produk) : asset('assets/landing/img/Studio1.jpg') }}"
                                 alt="{{ $product->nama_produk }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        </div>
                        <div class="flex flex-1 flex-col p-6">
                            <h3 class="text-lg font-semibold text-gray-900">{{ $product->nama_produk }}</h3>
                            <p class="mt-2 line-clamp-3 flex-1 text-sm text-gray-500">{{ \Illuminate\Support\Str::limit(strip_tags($product->deskripsi_produk), 120) }}</p>
                            <div class="mt-5 flex items-center justify-between border-t border-gray-100 pt-4">
                                <span class="text-lg font-bold text-primary-600">{{ $product->harga_rupiah }}</span>
                                <a href="{{ route('products.show', $product) }}" class="btn-primary px-4 py-2 text-sm">Detail</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-gray-200 bg-white py-16 text-center text-gray-500">
                        Belum ada paket tersedia.
                    </div>
                @endforelse
            </div>

            <div class="mt-12 text-center">
                <a href="{{ route('products.index') }}" class="btn-secondary px-6 py-3 text-base">Lihat Semua Paket</a>
            </div>
        </div>
    </section>

    {{-- Layanan --}}
    <section class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <span class="text-sm font-semibold uppercase tracking-wider text-primary-600">Layanan</span>
                <h2 class="mt-2 text-3xl font-bold text-gray-900 sm:text-4xl">Layanan fotografi lengkap</h2>
                <p class="mt-4 text-gray-500">Dari prewedding hingga family photoshoot, kami siap mengabadikannya.</p>
            </div>

            <div class="mt-14 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @php
                    $services = [
                        ['Prewedding', 'Momen romantis pasangan sebelum hari pernikahan.'],
                        ['Keluarga', 'Sesi hangat bersama orang-orang tersayang.'],
                        ['Wisuda', 'Rayakan kelulusan dengan foto berkesan.'],
                        ['Produk', 'Foto produk profesional untuk bisnis kamu.'],
                        ['Portrait', 'Tampilkan sisi terbaik dari dirimu.'],
                        ['Outdoor Session', 'Pemotretan di lokasi favoritmu.'],
                    ];
                @endphp

                @foreach ($services as $service)
                    <div class="flex gap-4 rounded-2xl border border-gray-100 bg-white p-6 shadow-card transition hover:border-primary-100 hover:bg-primary-50/30">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-50 text-primary-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z"/></svg>
                        </span>
                        <div>
                            <h3 class="font-semibold text-gray-900">{{ $service[0] }}</h3>
                            <p class="mt-1 text-sm text-gray-500">{{ $service[1] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Testimoni --}}
    <section class="bg-gray-50/70 py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <span class="text-sm font-semibold uppercase tracking-wider text-primary-600">Testimoni</span>
                <h2 class="mt-2 text-3xl font-bold text-gray-900 sm:text-4xl">Kata pelanggan kami</h2>
            </div>

            <div class="mt-14 grid grid-cols-1 gap-6 lg:grid-cols-3">
                @php
                    $testimonials = [
                        ['Hasil fotonya bagus banget dan prosesnya cepat. Timnya ramah dan profesional!', 'Sarah A.', 'Pelanggan Prewedding'],
                        ['Sangat puas dengan sesi foto keluarga. Anak-anak nyaman selama pemotretan.', 'Budi S.', 'Pelanggan Keluarga'],
                        ['Foto wisuda saya jadi lebih berkesan. Recommended banget untuk Ruang Rona!', 'Nadia P.', 'Pelanggan Wisuda'],
                    ];
                @endphp

                @foreach ($testimonials as $t)
                    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-card">
                        <div class="flex text-amber-400">
                            @for ($i = 0; $i < 5; $i++)
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.958a1 1 0 00.95.69h4.163c.969 0 1.371 1.24.588 1.81l-3.368 2.447a1 1 0 00-.364 1.118l1.287 3.957c.3.922-.755 1.688-1.539 1.118l-3.367-2.446a1 1 0 00-1.176 0l-3.367 2.446c-.783.57-1.838-.196-1.538-1.118l1.286-3.957a1 1 0 00-.363-1.118L2.05 9.385c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.951-.69l1.286-3.958z"/></svg>
                            @endfor
                        </div>
                        <p class="mt-4 text-gray-600">"{{ $t[0] }}"</p>
                        <div class="mt-5 flex items-center gap-3 border-t border-gray-100 pt-4">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-primary-50 text-sm font-semibold text-primary-600">{{ substr($t[1], 0, 1) }}</span>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ $t[1] }}</p>
                                <p class="text-xs text-gray-500">{{ $t[2] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="bg-white py-20">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <span class="text-sm font-semibold uppercase tracking-wider text-primary-600">FAQ</span>
                <h2 class="mt-2 text-3xl font-bold text-gray-900 sm:text-4xl">Pertanyaan umum</h2>
            </div>

            @php
                $faqs = [
                    ['Bagaimana cara melakukan booking?', 'Pilih paket foto, isi form booking dengan data dan tanggal pemotretan, lalu upload bukti pembayaran. Admin akan mengonfirmasi pesananmu.'],
                    ['Metode pembayaran apa saja yang tersedia?', 'Kami menerima transfer bank (BCA) dan Dana. Detail rekening tertera pada halaman detail paket saat melakukan booking.'],
                    ['Apakah bisa reschedule jadwal?', 'Bisa, selama masih ada slot. Silakan hubungi kami melalui WhatsApp atau halaman kontak untuk mengatur ulang jadwal.'],
                    ['Berapa lama hasil foto selesai?', 'Rata-rata 7-14 hari kerja tergantung paket dan tingkat editing yang dibutuhkan.'],
                ];
            @endphp

            <div x-data="{ open: 0 }" class="mt-10 space-y-3">
                @foreach ($faqs as $i => $faq)
                    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-card">
                        <button @click="open = open === {{ $i }} ? null : {{ $i }}"
                                :aria-expanded="open === {{ $i }}" aria-controls="faq-panel-{{ $i }}"
                                class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-500">
                            <span class="font-medium text-gray-900">{{ $faq[0] }}</span>
                            <svg aria-hidden="true" :class="open === {{ $i }} ? 'rotate-180 text-primary-600' : 'text-gray-400'" class="h-5 w-5 shrink-0 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                        </button>
                        <div id="faq-panel-{{ $i }}" x-show="open === {{ $i }}" x-cloak x-transition class="px-5 pb-4 text-sm text-gray-500">
                            {{ $faq[1] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="bg-white pb-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-primary-700 to-primary-500 px-8 py-14 text-center text-white sm:px-16">
                <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-white/10"></div>
                <div class="pointer-events-none absolute -bottom-20 -left-10 h-64 w-64 rounded-full bg-white/5"></div>
                <div class="relative">
                    <h2 class="text-3xl font-bold sm:text-4xl">Siap mengabadikan momenmu?</h2>
                    <p class="mx-auto mt-4 max-w-xl text-white/80">Booking sekarang dan dapatkan pengalaman pemotretan yang nyaman dengan hasil berkualitas tinggi.</p>
                    <div class="mt-8 flex flex-wrap justify-center gap-3">
                        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-white px-6 py-3 text-base font-semibold text-primary-600 shadow-sm transition hover:bg-white/90">
                            Booking Sekarang
                        </a>
                        <a href="https://wa.me/6281281330073" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-xl border border-white/40 px-6 py-3 text-base font-semibold text-white transition hover:bg-white/10">
                            <i class="fab fa-whatsapp"></i> Chat WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
