<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderPlacementTest extends TestCase
{
    use RefreshDatabase;

    public function test_missing_shipping_address_redirects_back_with_a_flash_message(): void
    {
        $user = $this->makeUserWithCart('missing-address@example.com', '09123456789', '');

        $this->actingAs($user)
            ->from(route('checkout'))
            ->post(route('checkout.place'), ['method' => 'cash on delivery'])
            ->assertRedirect(route('checkout'))
            ->assertSessionHas('messages', [
                'Please update your shipping address before checking out.',
            ]);

        $this->get(route('checkout'))
            ->assertOk()
            ->assertSee('Please update your shipping address before checking out.');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('cart', 1);
    }

    public function test_missing_phone_number_redirects_back_with_a_flash_message(): void
    {
        $user = $this->makeUserWithCart('missing-phone@example.com', '', '123 Test St, Manila');

        $this->actingAs($user)
            ->from(route('checkout'))
            ->post(route('checkout.place'), ['method' => 'cash on delivery'])
            ->assertRedirect(route('checkout'))
            ->assertSessionHas('messages', [
                'Please update your phone number before checking out.',
            ]);

        $this->get(route('checkout'))
            ->assertOk()
            ->assertSee('Please update your phone number before checking out.');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('cart', 1);
    }

    private function makeUserWithCart(string $email, string $number, string $address): User
    {
        $user = User::create([
            'name' => 'Checkout User',
            'email' => $email,
            'number' => $number,
            'password' => 'password123',
            'address' => $address,
        ]);

        $product = Product::create([
            'name' => 'Pancit',
            'category' => 'main dish',
            'price' => 120,
            'image' => 'pancit.jpg',
        ]);

        $user->cartItems()->create([
            'pid' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'quantity' => 1,
            'image' => $product->image,
        ]);

        return $user;
    }
}
