@extends('layouts.user')

@section('title', 'Status Order')
@section('subtitle', 'Daftar semua pesanan paket foto kamu')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">Pesanan Saya</h2>
            <p class="text-sm text-gray-500">Total {{ $orders->count() }} pesanan tercatat.</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn-primary">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Pesan Paket Baru
        </a>
    </div>

    <div class="card overflow-hidden">
        @if ($orders->isEmpty())
            <div class="px-5 py-16 text-center">
                <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </span>
                <p class="mt-4 text-gray-500">Kamu belum memiliki pesanan.</p>
                <a href="{{ route('products.index') }}" class="btn-primary mt-4">Lihat Paket</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100 text-sm">
                    <thead>
                        <tr class="bg-gray-50/80 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            <th class="px-5 py-3.5">Order</th>
                            <th class="px-5 py-3.5">Paket</th>
                            <th class="px-5 py-3.5">Tanggal Booking</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($orders as $order)
                            <tr class="transition hover:bg-gray-50/70">
                                <td class="px-5 py-4 font-semibold text-gray-800">#{{ $order->id }}</td>
                                <td class="px-5 py-4">
                                    <p class="font-medium text-gray-800">{{ $order->product?->nama_produk ?? 'Paket tidak tersedia' }}</p>
                                    <p class="text-xs text-gray-400">{{ $order->product?->harga_rupiah ?? '-' }}</p>
                                </td>
                                <td class="px-5 py-4 text-gray-600">{{ $order->tanggal_booking?->format('d M Y') }}</td>
                                <td class="px-5 py-4"><x-status-badge :status="$order->status" /></td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('orders.show', $order) }}" class="btn-secondary px-3 py-1.5 text-xs">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-100 px-5 py-4">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection
