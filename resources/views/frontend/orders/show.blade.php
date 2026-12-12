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
                        <a href="{{ route('orders.payment-proof', $order) }}" class="btn-secondary">
                            <svg aria-hidden="true" class="h-5 w-5 text-primary-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-4.5-4.5L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                            Unduh Bukti Pembayaran
                        </a>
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

            <div class="card">
                <div class="card-header"><h3 class="card-title">Pembayaran</h3></div>
                <div class="card-body space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">Invoice</span>
                        <span class="font-medium text-gray-800">{{ $order->invoice }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">Metode</span>
                        <span class="font-medium text-gray-800">{{ \App\Models\Order::labelMethod($order->payment_method) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">Harga Paket</span>
                        <span class="font-medium text-gray-800">{{ $order->product?->harga_rupiah ?? '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">Tagihan DP</span>
                        <span class="font-semibold text-primary-700">Rp {{ number_format($order->amount_due, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">Jatuh Tempo</span>
                        <span class="font-medium text-gray-800">{{ $order->payment_due_at?->format('d M Y H:i') ?? '-' }}</span>
                    </div>
                </div>
            </div>

            @if ($order->status === \App\Models\Order::STATUS_EXPIRED)
                <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    Batas pembayaran telah lewat. Pesanan ini tidak diproses.
                </div>
            @elseif ($order->hasProof())
                <div class="rounded-2xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                    Bukti pembayaran sudah diterima. Menunggu verifikasi admin.
                </div>
            @else
                <form action="{{ route('orders.payment-proof.store', $order) }}" method="POST" enctype="multipart/form-data" class="card">
                    @csrf
                    <div class="card-body text-sm">
                        <p class="font-semibold text-gray-800">Unggah Bukti Bayar</p>
                        <p class="mt-1 text-xs text-gray-500">
                            Transfer DP <strong>Rp {{ number_format($order->amount_due, 0, ',', '.') }}</strong> ke
                            {{ config('payments.bank.name') }} {{ config('payments.bank.number') }}
                            a/n {{ config('payments.bank.holder') }}, lalu unggah bukti di bawah.
                        </p>
                        <input type="file" name="bukti_pembayaran" accept=".jpg,.jpeg,.png,.pdf" required class="mt-3 block w-full text-xs text-gray-600">
                        <p class="mt-1 text-xs text-gray-400">JPG, PNG, atau PDF. Maks 5 MB.</p>
                        @error('bukti_pembayaran')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        <button type="submit" class="btn-primary mt-3 py-2">Kirim Bukti Bayar</button>
                    </div>
                </form>
            @endif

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
