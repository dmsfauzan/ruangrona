<?php

namespace Tests\Feature;

use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_filament_panel(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->assertTrue($admin->canAccessPanel(Filament::getPanel('admin')));

        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_customer_cannot_access_filament_panel(): void
    {
        $customer = User::factory()->create(['is_admin' => false]);

        $this->assertFalse($customer->canAccessPanel(Filament::getPanel('admin')));

        $this->actingAs($customer)->get('/admin')->assertStatus(403);
    }
}
