<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CookieFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_viewing_a_product_sets_last_viewed_product_cookie(): void
    {
        $product = Product::create([
            'name' => 'Adobo',
            'category' => 'main dish',
            'price' => 150,
            'image' => 'adobo.jpg',
        ]);

        $response = $this->get(route('products.show', $product->id));

        $response->assertOk();
        $response->assertCookie('last_viewed_product', (string) $product->id);
    }

    public function test_home_page_reads_last_viewed_product_cookie(): void
    {
        $product = Product::create([
            'name' => 'Sinigang',
            'category' => 'main dish',
            'price' => 180,
            'image' => 'sinigang.jpg',
        ]);

        $response = $this->withUnencryptedCookie('last_viewed_product', (string) $product->id)
            ->get(route('home'));

        $response->assertOk();
        $response->assertViewHas('lastViewedProduct', function ($viewProduct) use ($product) {
            return $viewProduct && $viewProduct->id === $product->id;
        });
    }
}
