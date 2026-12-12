<?php

namespace Tests\Feature;

use App\Filament\Resources\Users\UserResource;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    private function order(User $user, Product $product, string $status = Order::STATUS_PENDING): Order
    {
        return Order::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'nama_pelanggan' => $user->name,
            'email' => $user->email,
            'telepon' => '08123456789',
            'tanggal_booking' => now()->addDay(),
            'status' => $status,
        ]);
    }

    public function test_dashboard_renders_with_order_data(): void
    {
        $admin = $this->admin();
        $product = Product::create([
            'nama_produk' => 'Paket Wisuda',
            'harga_produk' => 250000,
            'is_active' => true,
        ]);

        $this->order($admin, $product, Order::STATUS_PENDING);
        $this->order($admin, $product, Order::STATUS_COMPLETED);

        $response = $this->actingAs($admin)->get('/admin')->assertOk();

        $response->assertSee('Performa Studio');
        $response->assertSee('Paket Terlaris');
        $response->assertSee('Pesanan Terbaru');
        $response->assertSee('rr-orders-chart');
        $response->assertSee('ApexCharts');
    }

    public function test_admin_can_view_order_detail_page(): void
    {
        $admin = $this->admin();
        $product = Product::create([
            'nama_produk' => 'Paket Keluarga',
            'harga_produk' => 500000,
            'is_active' => true,
        ]);

        $order = $this->order($admin, $product);

        $this->actingAs($admin)->get('/admin/orders/'.$order->id)->assertOk();
    }

    public function test_admin_can_list_users_but_not_create_or_edit(): void
    {
        $admin = $this->admin();
        $customer = User::factory()->create();

        $this->actingAs($admin)->get('/admin/users')->assertOk();
        $this->actingAs($admin)->get('/admin/users/'.$customer->id)->assertOk();

        $this->assertFalse(UserResource::canCreate());
        $this->assertFalse(UserResource::canEdit($customer));
        $this->assertFalse(UserResource::canDelete($customer));
    }

    public function test_customer_cannot_access_user_resource(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)->get('/admin/users')->assertForbidden();
    }

    public function test_status_transitions_are_restricted(): void
    {
        $this->assertTrue(Order::canTransitionTo(Order::STATUS_PENDING, Order::STATUS_CONFIRMED));
        $this->assertTrue(Order::canTransitionTo(Order::STATUS_CONFIRMED, Order::STATUS_COMPLETED));
        $this->assertTrue(Order::canTransitionTo(Order::STATUS_PENDING, Order::STATUS_CANCELLED));

        $this->assertFalse(Order::canTransitionTo(Order::STATUS_PENDING, Order::STATUS_COMPLETED));
        $this->assertFalse(Order::canTransitionTo(Order::STATUS_COMPLETED, Order::STATUS_CONFIRMED));
        $this->assertFalse(Order::canTransitionTo(Order::STATUS_CANCELLED, Order::STATUS_PENDING));

        $this->assertSame([], Order::allowedTransitions(Order::STATUS_CANCELLED));
    }
}
