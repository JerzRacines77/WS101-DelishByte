<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CancelOrderTest extends TestCase
{
    use RefreshDatabase;

    private function createOrderForUser(User $user, string $status = 'pending'): Order
    {
        $product = Product::create([
            'name'     => 'Lechon',
            'category' => 'main dish',
            'price'    => 500,
            'image'    => 'lechon.jpg',
        ]);

        $order = Order::create([
            'user_id'        => $user->id,
            'name'           => $user->name,
            'number'         => $user->number,
            'email'          => $user->email,
            'method'         => 'cash on delivery',
            'address'        => '123 Test St, Manila',
            'total_products' => 'Lechon (500 x 1)',
            'total_price'    => 500,
            'payment_status' => $status,
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'name'       => $product->name,
            'price'      => $product->price,
            'quantity'   => 1,
            'image'      => $product->image,
        ]);

        return $order;
    }

    private function makeUser(string $email): User
    {
        return User::create([
            'name'     => 'Test User',
            'email'    => $email,
            'number'   => '09123456789',
            'password' => 'password123',
            'address'  => '123 Test St, Manila',
        ]);
    }

    public function test_owner_can_cancel_their_own_pending_order(): void
    {
        $user  = $this->makeUser('owner@example.com');
        $order = $this->createOrderForUser($user, 'pending');

        $response = $this->actingAs($user)
            ->patch(route('orders.cancel', $order->id));

        $response->assertRedirect(route('orders'));
        $this->assertDatabaseHas('orders', [
            'id'             => $order->id,
            'payment_status' => 'cancelled',
        ]);

        $order->refresh();
        $this->assertNotNull($order->cleared_at);

        // Cancelled orders leave the active orders page
        $this->actingAs($user)
            ->get(route('orders'))
            ->assertDontSee('cancel order');

        // Cancelled orders appear in the history page
        $this->actingAs($user)
            ->get(route('orders.history'))
            ->assertSee('cancelled')
            ->assertSee('Lechon');
    }

    public function test_another_user_cannot_cancel_someone_elses_order(): void
    {
        $owner = $this->makeUser('owner2@example.com');
        $other = $this->makeUser('other@example.com');
        $order = $this->createOrderForUser($owner, 'pending');

        $response = $this->actingAs($other)
            ->patch(route('orders.cancel', $order->id));

        $response->assertNotFound();
        $this->assertDatabaseHas('orders', [
            'id'             => $order->id,
            'payment_status' => 'pending',
        ]);
    }

    public function test_cannot_cancel_a_non_pending_order(): void
    {
        $user  = $this->makeUser('delivering@example.com');
        $order = $this->createOrderForUser($user, 'delivering');

        $response = $this->actingAs($user)
            ->patch(route('orders.cancel', $order->id));

        $response->assertRedirect(route('orders'));
        $this->assertDatabaseHas('orders', [
            'id'             => $order->id,
            'payment_status' => 'delivering',
        ]);
    }
}
