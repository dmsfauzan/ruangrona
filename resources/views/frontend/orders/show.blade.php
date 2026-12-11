@extends('layouts.user')

@section('title', 'Detail Order #'.$order->id)
@section('subtitle', 'Rincian pesanan dan status pembayaran')

@section('content')
    <div class="mb-5">
        <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 transition hover:text-primary-600">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Status Order
        </a>
    </div>

    @php
        $steps = [
            \App\Models\Order::STATUS_PENDING => ['label' => 'Menunggu Konfirmasi', 'desc' => 'Pesanan diterima'],
            \App\Models\Order::STATUS_CONFIRMED => ['label' => 'Dikonfirmasi', 'desc' => 'Pembayaran diverifikasi'],
            \App\Models\Order::STATUS_COMPLETED => ['label' => 'Selesai', 'desc' => 'Sesi foto terlaksana'],
        ];
        $orderIndex = array_search($order->status, array_keys($steps), true);
        $isCancelled = $order->status === \App\Models\Order::STATUS_CANCELLED;
    @endphp

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Left --}}
        <div class="space-y-6 lg:col-span-2">
            <div class="card">
                <div class="card-header">
                    <div>
                        <h3 class="card-title">Order #{{ $order->id }}</h3>
                        <p class="text-xs text-gray-400">Dibuat {{ $order->created_at->format('d M Y H:i') }}</p>
                    </div>
                    <x-status-badge :status="$order->status" class="px-3 py-1 text-sm" />
                </div>

                <div class="card-body">
                    @if ($isCancelled)
                        <div class="flex items-center gap-3 rounded-xl border border-red-100 bg-red-50 p-4 text-sm text-red-700">
                            <svg class="h-6 w-6 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Pesanan ini telah dibatalkan. Silakan hubungi kami jika ini sebuah kekeliruan.
                        </div>
                    @else
                        <ol class="relative space-y-8 before:absolute before:left-[15px] before:top-2 before:h-[calc(100%-1rem)] before:w-0.5 before:bg-gray-200">
                            @foreach ($steps as $status => $step)
                                @php $done = $orderIndex !== false && array_search($status, array_keys($steps), true) <= $orderIndex; @endphp
                                <li class="relative flex gap-4">
                                    <span class="z-10 flex h-8 w-8 shrink-0 items-center justify-center rounded-full border-2 {{ $done ? 'border-primary-500 bg-primary-500 text-white' : 'border-gray-200 bg-white text-gray-300' }}">
                                        @if ($done)
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        @else
                                            <span class="h-2 w-2 rounded-full bg-current"></span>
                                        @endif
                                    </span>
                                    <div class="pt-1">
                                        <p class="text-sm font-semibold {{ $done ? 'text-gray-900' : 'text-gray-400' }}">{{ $step['label'] }}</p>
                                        <p class="text-xs text-gray-400">{{ $step['desc'] }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h3 class="card-title">Bukti Pembayaran</h3></div>
                <div class="card-body">
                    @if ($order->bukti_pembayaran)
                        @php $ext = strtolower(pathinfo($order->bukti_pembayaran, PATHINFO_EXTENSION)); @endphp
                        @if (in_array($ext, ['jpg', 'jpeg', 'png']))
                            <a href="{{ \Illuminate\Support\Facades\Storage::url($order->bukti_pembayaran) }}" target="_blank" rel="noopener" class="inline-block">
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($order->bukti_pembayaran) }}"
                                     alt="Bukti pembayaran" class="max-h-72 rounded-xl border border-gray-200 object-cover">
                            </a>
                        @else
                            <a href="{{ \Illuminate\Support\Facades\Storage::url($order->bukti_pembayaran) }}" target="_blank" rel="noopener" class="btn-secondary">
                                <svg class="h-5 w-5 text-red-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                Lihat Bukti Pembayaran (PDF)
                            </a>
                        @endif
                    @else
                        <p class="text-sm text-gray-500">Bukti pembayaran tidak tersedia.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Right --}}
        <div class="space-y-6">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Detail Paket</h3></div>
                <div class="card-body space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">Paket</span>
                        <span class="font-medium text-gray-800">{{ $order->product?->nama_produk ?? 'Tidak tersedia' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">Harga</span>
                        <span class="font-medium text-gray-800">{{ $order->product?->harga_rupiah ?? '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">Tanggal Booking</span>
                        <span class="font-medium text-gray-800">{{ $order->tanggal_booking?->format('d M Y') }}</span>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h3 class="card-title">Data Pemesan</h3></div>
                <div class="card-body space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">Nama</span>
                        <span class="font-medium text-gray-800">{{ $order->nama_pelanggan }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-gray-500">Email</span>
                        <span class="truncate font-medium text-gray-800">{{ $order->email }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">Telepon</span>
                        <span class="font-medium text-gray-800">{{ $order->telepon }}</span>
                    </div>
                </div>
            </div>

            <div class="card border-primary-100 bg-primary-50/50">
                <div class="card-body">
                    <p class="text-sm text-primary-800">
                        Status diperbarui admin setelah pembayaran diverifikasi. Untuk konfirmasi cepat, hubungi kami via
                        <a href="https://wa.me/6281281330073" target="_blank" rel="noopener" class="font-semibold underline">WhatsApp</a>.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
