<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_home_page_is_public(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_a_customer_cannot_open_admin_routes(): void
    {
        $user = User::create([
            'name' => 'Customer',
            'email' => 'customer@example.com',
            'number' => '09123456789',
            'password' => 'password123',
        ]);

        $this->actingAs($user)
            ->get('/admin/dashboard')
            ->assertForbidden();
    }

    public function test_a_guest_cannot_open_admin_routes(): void
    {
        $this->get('/admin/dashboard')
            ->assertRedirect(route('admin.login'));
    }

    public function test_an_admin_can_open_admin_routes(): void
    {
        $admin = Admin::create([
            'name' => 'school-admin',
            'password' => 'password123',
        ]);

        $this->actingAs($admin, 'admin')
            ->get('/admin/dashboard')
            ->assertOk();
    }

    public function test_cart_items_are_scoped_to_the_logged_in_user(): void
    {
        $owner = User::create([
            'name' => 'Owner',
            'email' => 'owner@example.com',
            'number' => '09111111111',
            'password' => 'password123',
        ]);
        $other = User::create([
            'name' => 'Other',
            'email' => 'other@example.com',
            'number' => '09222222222',
            'password' => 'password123',
        ]);
        $product = Product::create([
            'name' => 'Test Product',
            'category' => 'main dish',
            'price' => 100,
            'image' => 'test.jpg',
        ]);
        $item = Cart::create([
            'user_id' => $owner->id,
            'pid' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'quantity' => 1,
            'image' => $product->image,
        ]);

        $this->actingAs($other)
            ->patch("/cart/{$item->id}", ['qty' => 2])
            ->assertNotFound();

        $this->assertDatabaseHas('cart', ['id' => $item->id, 'quantity' => 1]);
    }

    public function test_hidden_and_deleted_products_are_removed_from_the_cart(): void
    {
        $user = User::create([
            'name' => 'Cart User',
            'email' => 'cart@example.com',
            'number' => '09333333333',
            'password' => 'password123',
        ]);
        $hidden = Product::create([
            'name' => 'Hidden Product',
            'category' => 'main dish',
            'price' => 100,
            'image' => 'hidden.jpg',
            'hidden_at' => now(),
        ]);

        $hiddenItem = Cart::create([
            'user_id' => $user->id,
            'pid' => $hidden->id,
            'name' => $hidden->name,
            'price' => $hidden->price,
            'quantity' => 1,
            'image' => $hidden->image,
        ]);
        $deletedItem = Cart::create([
            'user_id' => $user->id,
            'pid' => 999999,
            'name' => 'Deleted Product',
            'price' => 100,
            'quantity' => 1,
            'image' => 'deleted.jpg',
        ]);

        $this->actingAs($user)->get('/cart')->assertOk();

        $this->assertDatabaseMissing('cart', ['id' => $hiddenItem->id]);
        $this->assertDatabaseMissing('cart', ['id' => $deletedItem->id]);
    }
}
