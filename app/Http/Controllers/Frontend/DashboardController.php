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

        $stats = [
            'total' => $user->orders()->count(),
            'pending' => $user->orders()->where('status', Order::STATUS_PENDING)->count(),
            'confirmed' => $user->orders()->where('status', Order::STATUS_CONFIRMED)->count(),
            'completed' => $user->orders()->where('status', Order::STATUS_COMPLETED)->count(),
        ];

        $recentOrders = $user->orders()
            ->with('product')
            ->latest()
            ->limit(5)
            ->get();

        return view('frontend.dashboard', compact('stats', 'recentOrders'));
    }
}
