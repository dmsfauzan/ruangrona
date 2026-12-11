<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = auth()->user()
            ->orders()
            ->with('product')
            ->latest()
            ->get();

        return view('frontend.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $this->authorize('view', $order);

        $order->load('product');

        return view('frontend.orders.show', compact('order'));
    }

    public function store(StoreOrderRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();

        $path = $request->file('bukti_pembayaran')->store('uploads/bukti', 'public');

        $order = Order::create([
            'user_id' => $request->user()->id,
            'product_id' => $product->id,
            'nama_pelanggan' => $data['nama'],
            'email' => $data['email'],
            'telepon' => $data['telepon'],
            'tanggal_booking' => $data['tanggal'],
            'bukti_pembayaran' => $path,
            'status' => Order::STATUS_PENDING,
        ]);

        return redirect()
            ->route('orders.show', $order)
            ->with('status', 'Pesanan berhasil dibuat. Silakan tunggu konfirmasi dari admin.');
    }
}
