@extends('layouts.user')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan aktivitas booking kamu')

@section('content')
    @php
        $user = auth()->user();
        $avatar = $user->foto_profile
            ? \Illuminate\Support\Facades\Storage::url($user->foto_profile)
            : asset('assets/landing/img/default-avatar.svg');
    @endphp

    {{-- Hero --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-primary-600 to-primary-500 p-6 text-white shadow-card sm:p-8">
        <div class="pointer-events-none absolute -right-10 -top-16 h-48 w-48 rounded-full bg-white/10"></div>
        <div class="pointer-events-none absolute -bottom-20 right-24 h-40 w-40 rounded-full bg-white/5"></div>
        <div class="relative flex flex-wrap items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <img src="{{ $avatar }}" alt="Foto profil {{ $user->name }}" class="h-16 w-16 rounded-2xl object-cover ring-4 ring-white/30">
                <div>
                    <p class="text-sm text-white/80">Selamat datang kembali,</p>
                    <h2 class="text-xl font-bold sm:text-2xl">{{ $user->name }}</h2>
                    <p class="mt-1 text-sm text-white/80">Pantau status pesanan paket fotomu di sini.</p>
                </div>
            </div>
            <a href="{{ route('products.index') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-semibold text-primary-600 shadow-sm transition hover:bg-white/90">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Pesan Paket Baru
            </a>
        </div>
    </div>

    {{-- Stats --}}
    <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
        @php
            $cards = [
                ['label' => 'Total Order', 'value' => $stats['total'], 'icon' => 'chart', 'chip' => 'bg-primary-50 text-primary-600'],
                ['label' => 'Menunggu Konfirmasi', 'value' => $stats['pending'], 'icon' => 'clock', 'chip' => 'bg-amber-50 text-amber-600'],
                ['label' => 'Dikonfirmasi', 'value' => $stats['confirmed'], 'icon' => 'check', 'chip' => 'bg-sun-50 text-sun-600'],
                ['label' => 'Selesai', 'value' => $stats['completed'], 'icon' => 'flag', 'chip' => 'bg-green-50 text-green-600'],
            ];
        @endphp

        @foreach ($cards as $card)
            <div class="card">
                <div class="card-body flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">{{ $card['label'] }}</p>
                        <p class="mt-2 text-3xl font-bold text-gray-900">{{ $card['value'] }}</p>
                    </div>
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl {{ $card['chip'] }}">
                        @if ($card['icon'] === 'clock')
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        @elseif ($card['icon'] === 'check')
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        @elseif ($card['icon'] === 'flag')
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3v1.5M3 21v-6m0 0l2.77-.693a9 9 0 016.208.682l.108.054a9 9 0 006.086.71l3.114-.732a48.524 48.524 0 01-.005-10.499l-3.11.732a9 9 0 01-6.085-.711l-.108-.054a9 9 0 00-6.208-.682L3 4.5M3 15V4.5"/></svg>
                        @else
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
                        @endif
                    </span>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Content grid --}}
    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Recent orders --}}
        <div class="card lg:col-span-2">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Order Terbaru</h3>
                    <p class="text-xs text-gray-400">5 pesanan terakhir kamu</p>
                </div>
                <a href="{{ route('orders.index') }}" class="text-sm font-medium text-primary-600 hover:text-primary-700">Lihat semua</a>
            </div>

            @if ($recentOrders->isEmpty())
                <div class="px-5 py-14 text-center">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </span>
                    <p class="mt-3 text-sm text-gray-500">Kamu belum memiliki order.</p>
                    <a href="{{ route('products.index') }}" class="btn-primary mt-4">Pesan Paket Sekarang</a>
                </div>
            @else
                <div class="divide-y divide-gray-100">
                    @foreach ($recentOrders as $order)
                        <div class="flex items-center gap-4 px-5 py-4 transition hover:bg-gray-50/70">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gray-100 text-gray-500">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z"/></svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-gray-800">{{ $order->product?->nama_produk ?? 'Paket tidak tersedia' }}</p>
                                <p class="text-xs text-gray-500">Order #{{ $order->id }} · {{ $order->tanggal_booking?->format('d M Y') }}</p>
                            </div>
                            <x-status-badge :status="$order->status" />
                            <a href="{{ route('orders.show', $order) }}" class="btn-ghost inline-flex">Detail</a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Side column --}}
        <div class="space-y-6">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Aksi Cepat</h3></div>
                <div class="card-body space-y-2">
                    <a href="{{ route('products.index') }}" class="flex items-center gap-3 rounded-xl border border-gray-100 p-3 transition hover:border-primary-200 hover:bg-primary-50/40">
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary-50 text-primary-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121 0 2.1-.764 2.378-1.85l1.6-6.4A1.125 1.125 0 0019.7 5.25H5.106M7.5 14.25L5.106 5.25"/></svg>
                        </span>
                        <div>
                            <p class="text-sm font-medium text-gray-800">Pesan Paket</p>
                            <p class="text-xs text-gray-500">Lihat semua paket foto</p>
                        </div>
                    </a>
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-xl border border-gray-100 p-3 transition hover:border-primary-200 hover:bg-primary-50/40">
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary-50 text-primary-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a7.5 7.5 0 0115 0v.75H4.5v-.75z"/></svg>
                        </span>
                        <div>
                            <p class="text-sm font-medium text-gray-800">Edit Profil</p>
                            <p class="text-xs text-gray-500">Perbarui data akun kamu</p>
                        </div>
                    </a>
                </div>
            </div>

            <div class="card overflow-hidden">
                <div class="bg-gradient-to-br from-gray-900 to-gray-800 p-5 text-white">
                    <h3 class="font-semibold">Butuh bantuan?</h3>
                    <p class="mt-1 text-sm text-white/70">Hubungi tim Ruang Rona untuk pertanyaan seputar jadwal atau paket.</p>
                    <a href="https://wa.me/6281281330073" target="_blank" rel="noopener"
                       class="mt-4 inline-flex items-center gap-2 rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-900 transition hover:bg-white/90">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163a11.867 11.867 0 01-1.587-5.946C.16 5.335 5.495 0 12.05 0a11.82 11.82 0 018.413 3.488 11.82 11.82 0 013.48 8.414c-.003 6.557-5.338 11.892-11.893 11.892a11.9 11.9 0 01-5.688-1.448L.057 24z"/></svg>
                        Chat WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
