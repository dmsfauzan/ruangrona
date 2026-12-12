<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;

class ExpireUnpaidOrders extends Command
{
    protected $signature = 'orders:expire-unpaid';

    protected $description = 'Tandai pesanan yang belum dibayar setelah batas waktu sebagai kedaluwarsa';

    public function handle(): int
    {
        $count = Order::query()
            ->where('status', Order::STATUS_PENDING)
            ->whereNull('bukti_pembayaran')
            ->whereNotNull('payment_due_at')
            ->where('payment_due_at', '<', now())
            ->update(['status' => Order::STATUS_EXPIRED]);

        $this->info("{$count} pesanan ditandai kedaluwarsa.");

        return self::SUCCESS;
    }
}
