@props(['status'])

@php
    $classes = match ($status) {
        \App\Models\Order::STATUS_CONFIRMED => 'bg-accent-100 text-accent-800',
        \App\Models\Order::STATUS_COMPLETED => 'bg-green-100 text-green-800',
        \App\Models\Order::STATUS_CANCELLED => 'bg-red-100 text-red-800',
        default => 'bg-amber-100 text-amber-800',
    };

    $label = match ($status) {
        \App\Models\Order::STATUS_CONFIRMED => 'Dikonfirmasi',
        \App\Models\Order::STATUS_COMPLETED => 'Selesai',
        \App\Models\Order::STATUS_CANCELLED => 'Dibatalkan',
        default => 'Menunggu Konfirmasi',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium $classes"]) }}>
    {{ $label }}
</span>
