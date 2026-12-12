<?php

namespace App\Filament\Pages;

use App\Models\Order;
use App\Models\Product;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Dasbor';

    protected string $view = 'filament.pages.dashboard';

    public function getHeading(): string
    {
        return 'Dasbor';
    }

    public function getSubheading(): ?string
    {
        return 'Ringkasan pesanan, pelanggan, dan performa studio.';
    }

    /** @return array<string, mixed> */
    protected function getViewData(): array
    {
        $now = now();
        $start = $now->copy()->subMonths(5)->startOfMonth();
        $orders = Order::query()->where('created_at', '>=', $start)->get();
        $revenue = $orders->where('status', Order::STATUS_COMPLETED)
            ->sum(fn (Order $order): int => (int) ($order->product?->harga_produk ?? 0));
        $previousMonth = $now->copy()->subMonthNoOverflow();
        $currentMonth = $orders->filter(fn (Order $order): bool => $order->created_at?->isSameMonth($now))->count();
        $lastMonth = $orders->filter(fn (Order $order): bool => $order->created_at?->isSameMonth($previousMonth))->count();
        $trend = $lastMonth > 0 ? round((($currentMonth - $lastMonth) / $lastMonth) * 100, 1) : ($currentMonth > 0 ? 100 : 0);

        $months = collect(range(5, 0))->map(function (int $offset) use ($now, $orders): array {
            $month = $now->copy()->subMonthsNoOverflow($offset);
            $monthOrders = $orders->filter(fn (Order $order): bool => $order->created_at?->isSameMonth($month));

            return [
                'label' => $month->translatedFormat('M'),
                'orders' => $monthOrders->count(),
                'revenue' => $monthOrders->where('status', Order::STATUS_COMPLETED)
                    ->sum(fn (Order $order): int => (int) ($order->product?->harga_produk ?? 0)),
            ];
        })->values()->all();

        $statusCounts = collect(Order::STATUSES)->mapWithKeys(
            fn (string $status): array => [$status => Order::where('status', $status)->count()]
        );

        return [
            'totalOrders' => Order::count(),
            'revenue' => $revenue,
            'trend' => $trend,
            'months' => $months,
            'monthLabels' => array_column($months, 'label'),
            'monthOrders' => array_column($months, 'orders'),
            'monthRevenue' => array_column($months, 'revenue'),
            'statusSeries' => [
                $statusCounts[Order::STATUS_PENDING],
                $statusCounts[Order::STATUS_CONFIRMED],
                $statusCounts[Order::STATUS_COMPLETED],
                $statusCounts[Order::STATUS_CANCELLED],
            ],
            'statusCounts' => $statusCounts,
            'recentOrders' => Order::query()->with('product')->latest()->limit(6)->get(),
            'bestProducts' => Product::query()->withCount('orders')->orderByDesc('orders_count')->limit(5)->get(),
        ];
    }
}
