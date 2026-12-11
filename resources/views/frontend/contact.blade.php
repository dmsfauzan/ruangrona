@extends('layouts.public')

@section('title', 'Kontak')
@section('meta_description', 'Hubungi Ruang Rona untuk pertanyaan seputar paket dan jadwal pemotretan.')

@section('content')
    <section class="border-b border-gray-100 bg-gradient-to-b from-primary-50/70 to-white">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <nav class="flex items-center gap-2 text-sm text-gray-500">
                <a href="{{ route('home') }}" class="hover:text-primary-600">Beranda</a>
                <span>/</span>
                <span class="font-medium text-gray-700">Kontak</span>
            </nav>
            <h1 class="mt-4 max-w-3xl text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl">Hubungi kami</h1>
            <p class="mt-4 max-w-2xl text-lg text-gray-500">Punya pertanyaan seputar paket atau jadwal pemotretan? Kami siap membantu.</p>
        </div>
    </section>

    <section class="bg-white py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-5">
                {{-- Info --}}
                <div class="space-y-4 lg:col-span-2">
                    @php
                        $contacts = [
                            ['Alamat', 'Jakarta Timur, Indonesia', 'map'],
                            ['Email', 'halo@ruangrona.com', 'mail'],
                            ['Telepon', '0812-8133-0073', 'phone'],
                        ];
                    @endphp

                    @foreach ($contacts as $c)
                        <div class="flex gap-4 rounded-2xl border border-gray-100 bg-white p-5 shadow-card">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-50 text-primary-600">
                                @if ($c[2] === 'mail')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                                @elseif ($c[2] === 'phone')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                                @else
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                @endif
                            </span>
                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-gray-400">{{ $c[0] }}</p>
                                <p class="mt-1 font-medium text-gray-800">{{ $c[1] }}</p>
                            </div>
                        </div>
                    @endforeach

                    <div class="rounded-2xl border border-gray-100 bg-gray-50 p-5">
                        <p class="text-sm font-semibold text-gray-800">Jam Operasional</p>
                        <ul class="mt-2 space-y-2 text-sm text-gray-600">
                            <li class="flex justify-between"><span>Senin - Kamis</span><span class="font-medium text-gray-800">09.00 - 17.00</span></li>
                            <li class="flex justify-between"><span>Jumat</span><span class="font-medium text-gray-800">Libur</span></li>
                            <li class="flex justify-between"><span>Sabtu - Minggu</span><span class="font-medium text-gray-800">09.00 - 17.00</span></li>
                        </ul>
                    </div>

                    <a href="https://wa.me/6281281330073" target="_blank" rel="noopener" class="btn-primary w-full py-3 text-base">
                        <i class="fab fa-whatsapp"></i> Chat WhatsApp
                    </a>
                </div>

                {{-- Form --}}
                <div class="lg:col-span-3">
                    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-card sm:p-8">
                        <h2 class="text-lg font-semibold text-gray-900">Kirim Pesan</h2>
                        <p class="mt-1 text-sm text-gray-500">Pesan akan diteruskan melalui WhatsApp kami.</p>

                        <form id="contact-form" class="mt-6 space-y-5">
                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="c_name" class="form-label">Nama</label>
                                    <input type="text" id="c_name" required class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500">
                                </div>
                                <div>
                                    <label for="c_email" class="form-label">Email</label>
                                    <input type="email" id="c_email" required class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500">
                                </div>
                            </div>
                            <div>
                                <label for="c_subject" class="form-label">Subjek</label>
                                <input type="text" id="c_subject" required class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500">
                            </div>
                            <div>
                                <label for="c_message" class="form-label">Pesan</label>
                                <textarea id="c_message" rows="5" required class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500"></textarea>
                            </div>
                            <button type="submit" class="btn-primary px-6 py-3 text-base">Kirim Pesan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.getElementById('contact-form').addEventListener('submit', function (e) {
            e.preventDefault();
            const name = document.getElementById('c_name').value;
            const email = document.getElementById('c_email').value;
            const subject = document.getElementById('c_subject').value;
            const message = document.getElementById('c_message').value;

            const text = `Halo Ruang Rona,%0A%0ANama: ${encodeURIComponent(name)}%0AEmail: ${encodeURIComponent(email)}%0ASubjek: ${encodeURIComponent(subject)}%0A%0A${encodeURIComponent(message)}`;
            window.open('https://wa.me/6281281330073?text=' + text, '_blank');
        });
    </script>
@endpush
