@extends('layouts.public')

@section('title', 'Paket Foto')
@section('meta_description', 'Pilihan paket foto Ruang Rona: prewedding, keluarga, wisuda, produk, dan portrait.')

@section('content')
    <section class="border-b border-gray-100 bg-gradient-to-b from-primary-50/70 to-white">
        <div class="mx-auto max-w-7xl px-4 py-16 text-center sm:px-6 lg:px-8 lg:py-20">
            <span class="text-sm font-semibold uppercase tracking-wider text-primary-600">Paket Kami</span>
            <h1 class="mt-3 text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl">Pilih paket fotomu</h1>
            <p class="mx-auto mt-4 max-w-xl text-lg text-gray-500">Harga dan detail dapat menyesuaikan kebutuhan sesi pemotretanmu.</p>
        </div>
    </section>

    <section class="bg-white py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($products as $product)
                    <div class="group flex flex-col overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-card transition hover:-translate-y-1 hover:shadow-dropdown">
                        <div class="relative h-56 overflow-hidden">
                            <img src="{{ $product->foto_produk ? \Illuminate\Support\Facades\Storage::url($product->foto_produk) : asset('assets/landing/img/Studio1.jpg') }}"
                                 alt="{{ $product->nama_produk }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        </div>
                        <div class="flex flex-1 flex-col p-6">
                            <h2 class="text-lg font-semibold text-gray-900">{{ $product->nama_produk }}</h2>
                            <p class="mt-2 line-clamp-3 flex-1 text-sm text-gray-500">{{ \Illuminate\Support\Str::limit(strip_tags($product->deskripsi_produk), 140) }}</p>
                            <div class="mt-5 border-t border-gray-100 pt-4">
                                <p class="text-xs uppercase tracking-wide text-gray-400">Mulai dari</p>
                                <div class="mt-1 flex items-center justify-between">
                                    <span class="text-xl font-bold text-primary-600">{{ $product->harga_rupiah }}</span>
                                    <a href="{{ route('products.show', $product) }}" class="btn-primary px-4 py-2 text-sm">Detail & Booking</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-gray-200 py-16 text-center text-gray-500">
                        Belum ada paket tersedia.
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
