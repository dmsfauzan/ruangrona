<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = auth()->user()
            ->orders()
            ->with('product')
            ->latest()
            ->paginate(10);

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
        abort_unless($product->is_active, 404);

        $data = $request->validated();

        $path = $request->file('bukti_pembayaran')->store('uploads/bukti', 'local');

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

    /**
     * Sajikan bukti pembayaran hanya untuk pemilik order atau admin.
     */
    public function bukti(Order $order): StreamedResponse
    {
        $this->authorize('view', $order);

        abort_if(empty($order->bukti_pembayaran), 404);

        // File baru disimpan di disk private; fallback ke disk public untuk data legacy.
        $disk = Storage::disk('local');

        if (! $disk->exists($order->bukti_pembayaran)) {
            $disk = Storage::disk('public');
            abort_unless($disk->exists($order->bukti_pembayaran), 404);
        }

        return $disk->download($order->bukti_pembayaran);
    }
}
