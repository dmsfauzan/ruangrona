<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    private function product(): Product
    {
        return Product::create([
            'nama_produk' => 'Paket Test',
            'deskripsi_produk' => 'Deskripsi paket test',
            'harga_produk' => 100000,
            'is_active' => true,
        ]);
    }

    public function test_home_page_can_be_rendered(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_catalog_page_can_be_rendered(): void
    {
        $this->product();

        $this->get('/paket')->assertOk();
    }

    public function test_product_detail_can_be_rendered(): void
    {
        $product = $this->product();

        $this->get(route('products.show', $product))->assertOk();
    }

    public function test_guest_cannot_create_order(): void
    {
        $product = $this->product();

        $this->post(route('orders.store', $product), [])->assertRedirect('/login');
    }

    public function test_authenticated_user_can_create_order(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $product = $this->product();

        $response = $this->actingAs($user)->post(route('orders.store', $product), [
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'telepon' => '08123456789',
            'tanggal' => now()->addDay()->format('Y-m-d'),
            'payment_method' => 'transfer',
            'bukti_pembayaran' => UploadedFile::fake()->image('bukti.jpg'),
        ]);

        $response->assertRedirect();

        $order = Order::where('user_id', $user->id)->firstOrFail();

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'status' => Order::STATUS_PENDING,
        ]);

        Storage::disk('local')->assertExists($order->bukti_pembayaran);
    }

    public function test_unverified_user_can_view_dashboard(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->get('/dashboard')->assertOk();
    }

    public function test_unverified_user_cannot_create_order(): void
    {
        Storage::fake('local');

        $user = User::factory()->unverified()->create();
        $product = $this->product();

        $this->actingAs($user)->post(route('orders.store', $product), [
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'telepon' => '08123456789',
            'tanggal' => now()->addDay()->format('Y-m-d'),
            'payment_method' => 'transfer',
            'bukti_pembayaran' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertRedirect(route('verification.notice'));

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_inactive_product_cannot_be_ordered(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $product = $this->product();
        $product->update(['is_active' => false]);

        $this->actingAs($user)->post(route('orders.store', $product), [
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'telepon' => '08123456789',
            'tanggal' => now()->addDay()->format('Y-m-d'),
            'payment_method' => 'transfer',
            'bukti_pembayaran' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertNotFound();

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_order_requires_valid_data(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $product = $this->product();

        $response = $this->actingAs($user)->post(route('orders.store', $product), [
            'nama' => '',
            'email' => 'bukan-email',
            'telepon' => 'abc',
            'tanggal' => now()->subDay()->format('Y-m-d'),
        ]);

        $response->assertSessionHasErrors(['nama', 'email', 'telepon', 'tanggal', 'payment_method']);
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_user_cannot_view_another_users_order(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $product = $this->product();

        $order = Order::create([
            'user_id' => $owner->id,
            'product_id' => $product->id,
            'nama_pelanggan' => $owner->name,
            'email' => $owner->email,
            'telepon' => '08123456789',
            'tanggal_booking' => now()->addDay(),
            'status' => Order::STATUS_PENDING,
        ]);

        $this->actingAs($other)->get(route('orders.show', $order))->assertForbidden();
        $this->actingAs($owner)->get(route('orders.show', $order))->assertOk();
    }

    public function test_payment_proof_is_only_served_to_order_owner_or_admin(): void
    {
        Storage::fake('local');

        $owner = User::factory()->create();
        $other = User::factory()->create();
        $admin = User::factory()->create(['is_admin' => true]);
        $product = $this->product();

        Storage::disk('local')->put('uploads/bukti/bukti.jpg', 'dummy');

        $order = Order::create([
            'user_id' => $owner->id,
            'product_id' => $product->id,
            'nama_pelanggan' => $owner->name,
            'email' => $owner->email,
            'telepon' => '08123456789',
            'tanggal_booking' => now()->addDay(),
            'bukti_pembayaran' => 'uploads/bukti/bukti.jpg',
            'status' => Order::STATUS_PENDING,
        ]);

        $this->actingAs($other)->get(route('orders.payment-proof', $order))->assertForbidden();
        $this->actingAs($owner)->get(route('orders.payment-proof', $order))->assertOk();
        $this->actingAs($admin)->get(route('orders.payment-proof', $order))->assertOk();
    }

    public function test_authenticated_user_can_view_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard')->assertOk();
    }

    public function test_authenticated_user_can_view_orders_index(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/status-order')->assertOk();
    }

    public function test_admin_flag_is_recognized(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $customer = User::factory()->create(['is_admin' => false]);

        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($customer->isAdmin());
    }
}
