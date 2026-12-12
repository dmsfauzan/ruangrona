@extends('layouts.public')

@section('title', $product->nama_produk)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($product->deskripsi_produk), 150))

@section('content')
    <div class="border-b border-gray-100 bg-gray-50/70">
        <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-sm text-gray-500">
                <a href="{{ route('home') }}" class="hover:text-primary-600">Beranda</a>
                <span>/</span>
                <a href="{{ route('products.index') }}" class="hover:text-primary-600">Paket Foto</a>
                <span>/</span>
                <span class="font-medium text-gray-700">{{ $product->nama_produk }}</span>
            </nav>
        </div>
    </div>

    <section class="bg-white py-12 lg:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-5">
                {{-- Detail --}}
                <div class="lg:col-span-3">
                    <div class="overflow-hidden rounded-2xl border border-gray-100 shadow-card">
                        <img src="{{ $product->foto_url }}"
                             alt="{{ $product->nama_produk }}" class="h-[380px] w-full object-cover lg:h-[460px]">
                    </div>

                    <span class="mt-8 inline-flex items-center gap-2 rounded-full border border-primary-100 bg-primary-50 px-3.5 py-1.5 text-xs font-medium text-primary-700">
                        Paket Foto
                    </span>
                    <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">{{ $product->nama_produk }}</h1>
                    <p class="mt-3 text-2xl font-bold text-primary-600">{{ $product->harga_rupiah }}</p>

                    <div class="mt-6 border-t border-gray-100 pt-6">
                        <h2 class="text-sm font-semibold uppercase tracking-wider text-gray-500">Deskripsi Paket</h2>
                        <div class="mt-3 whitespace-pre-line text-gray-600">{{ $product->deskripsi_produk }}</div>
                    </div>
                </div>

                {{-- Booking --}}
                <div class="lg:col-span-2">
                    <div class="lg:sticky lg:top-24">
                        <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-card">
                            <h2 class="text-lg font-semibold text-gray-900">Form Booking</h2>
                            <p class="mt-1 text-sm text-gray-500">Isi data berikut untuk memesan paket ini.</p>

                            @auth
                                <form method="POST" action="{{ route('orders.store', $product) }}" enctype="multipart/form-data" class="mt-6 space-y-4">
                                    @csrf

                                    <div>
                                        <label for="nama" class="form-label">Nama Lengkap</label>
                                        <input type="text" id="nama" name="nama" value="{{ old('nama', auth()->user()->name) }}" required
                                               class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500 @error('nama') border-red-400 @enderror">
                                        @error('nama')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                                    </div>

                                    <div>
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" required
                                               class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500 @error('email') border-red-400 @enderror">
                                        @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                                    </div>

                                    <div>
                                        <label for="telepon" class="form-label">No. Handphone</label>
                                        <input type="tel" id="telepon" name="telepon" value="{{ old('telepon') }}" placeholder="08xxxxxxxxxx" inputmode="tel" pattern="[0-9+\-\s()]+" required
                                               @error('telepon') aria-invalid="true" aria-describedby="telepon-error" @enderror
                                               class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500 @error('telepon') border-red-400 @enderror">
                                        @error('telepon')<p id="telepon-error" class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                                    </div>

                                    <div>
                                        <label for="tanggal" class="form-label">Tanggal Booking</label>
                                        <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal') }}" min="{{ now()->format('Y-m-d') }}" required
                                               class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500 @error('tanggal') border-red-400 @enderror">
                                        @error('tanggal')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                                    </div>

                                    <div>
                                        <label for="payment_method" class="form-label">Metode Pembayaran</label>
                                        <select id="payment_method" name="payment_method" required class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500 @error('payment_method') border-red-400 @enderror">
                                            <option value="transfer" @selected(old('payment_method', 'transfer') === 'transfer')>Transfer Bank</option>
                                            <option value="cash" @selected(old('payment_method') === 'cash')>Bayar di Studio</option>
                                        </select>
                                        <p class="mt-1 text-xs text-gray-400">DP {{ config('payments.dp_percent') }}% dibayar untuk mengunci jadwal.</p>
                                        @error('payment_method')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                                    </div>

                                    <div>
                                        <label for="bukti_pembayaran" class="form-label">Bukti Pembayaran <span class="font-normal text-gray-400">(opsional)</span></label>
                                        <input type="file" id="bukti_pembayaran" name="bukti_pembayaran" accept=".jpg,.jpeg,.png,.pdf"
                                               class="block w-full text-sm text-gray-600 file:mr-3 file:rounded-lg file:border-0 file:bg-primary-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-primary-700 hover:file:bg-primary-100 @error('bukti_pembayaran') border border-red-400 rounded-lg p-1 @enderror">
                                        <p class="mt-1 text-xs text-gray-400">Bukti bisa diunggah sekarang atau setelah pesanan dibuat.</p>
                                        @error('bukti_pembayaran')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                                    </div>

                                    <button type="submit" class="btn-primary w-full py-3 text-base">Pesan Sekarang</button>
                                </form>
                            @else
                                <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                                    Silakan <a href="{{ route('login') }}" class="font-semibold underline">login</a> terlebih dahulu untuk memesan paket ini.
                                    Belum punya akun? <a href="{{ route('register') }}" class="font-semibold underline">Daftar di sini</a>.
                                </div>
                            @endauth
                        </div>

                        <div class="mt-4 rounded-2xl border border-gray-100 bg-gray-50 p-5 text-sm text-gray-600">
                            <p class="font-semibold text-gray-800">Cara Booking</p>
                            <ol class="mt-3 space-y-3">
                                <li class="flex gap-3">
                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary-100 text-xs font-bold text-primary-700">1</span>
                                    <span><span class="font-medium text-gray-800">Isi form booking.</span> Pilih tanggal dan metode pembayaran.</span>
                                </li>
                                <li class="flex gap-3">
                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary-100 text-xs font-bold text-primary-700">2</span>
                                    <span><span class="font-medium text-gray-800">Bayar DP {{ config('payments.dp_percent') }}%.</span> Instruksi pembayaran muncul di halaman pesanan.</span>
                                </li>
                                <li class="flex gap-3">
                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary-100 text-xs font-bold text-primary-700">3</span>
                                    <span><span class="font-medium text-gray-800">Unggah bukti bayar.</span> Admin memverifikasi dalam 1×24 jam.</span>
                                </li>
                            </ol>
                            <a href="https://wa.me/{{ config('payments.whatsapp') }}" target="_blank" rel="noopener" class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-primary-700 hover:text-primary-800">
                                Butuh bantuan? Chat admin
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
