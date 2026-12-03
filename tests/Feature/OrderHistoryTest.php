<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_history_displays_deleted_user_for_orphaned_order(): void
    {
        $admin = Admin::create([
            'name' => 'history_admin',
            'password' => 'secret123',
        ]);

        $user = User::create([
            'name' => 'Deleted Customer',
            'email' => 'deleted-customer@example.com',
            'number' => '09123456789',
            'password' => 'password123',
            'address' => '123 Test St',
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'number' => $user->number,
            'email' => $user->email,
            'method' => 'cash on delivery',
            'address' => $user->address,
            'total_products' => 'Test product (100 x 1)',
            'total_price' => 100,
            'payment_status' => 'completed',
            'cleared_at' => now(),
        ]);

        $user->delete();

        $response = $this->actingAs($admin, 'admin')->get(route('admin.history'));

        $response->assertOk();
        $response->assertSee('Deleted User');
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'user_id' => null]);
    }
}
