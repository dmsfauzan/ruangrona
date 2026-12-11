<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $orders = $user->orders()->with('product')->latest()->get();

        $stats = [
            'total' => $orders->count(),
            'pending' => $orders->where('status', Order::STATUS_PENDING)->count(),
            'confirmed' => $orders->where('status', Order::STATUS_CONFIRMED)->count(),
            'completed' => $orders->where('status', Order::STATUS_COMPLETED)->count(),
        ];

        $recentOrders = $orders->take(5);

        return view('frontend.dashboard', compact('stats', 'recentOrders'));
    }
}
