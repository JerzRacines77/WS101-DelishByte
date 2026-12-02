<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_orders_page(): void
    {
        $user = User::create([
            'name' => 'Order Tester',
            'email' => 'ordertester@example.com',
            'number' => '09123456789',
            'password' => 'password123',
            'address' => '123 Test St, Test City',
        ]);

        $product = Product::create([
            'name' => 'Pancit',
            'category' => 'main dish',
            'price' => 120,
            'image' => 'pancit.jpg',
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'number' => $user->number,
            'email' => $user->email,
            'method' => 'cash on delivery',
            'address' => $user->address,
            'total_products' => 'Pancit (120 x 1)',
            'total_price' => 120,
            'payment_status' => 'pending',
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'quantity' => 1,
            'image' => $product->image,
        ]);

        $response = $this->actingAs($user)->get(route('orders'));

        $response->assertOk();
        $response->assertSee('placed orders');
        $response->assertSee('Pancit');
        $response->assertSee('cash on delivery');
    }
}
