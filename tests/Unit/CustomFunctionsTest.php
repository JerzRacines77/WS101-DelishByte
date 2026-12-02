<?php

namespace Tests\Unit;

use Tests\TestCase;

class CustomFunctionsTest extends TestCase
{
    public function test_format_price(): void
    {
        $this->assertSame('₱0.00', format_price(0));
        $this->assertSame('₱120.00', format_price(120));
        $this->assertSame('₱1,250.50', format_price(1250.5));
    }

    public function test_calculate_cart_total(): void
    {
        $items = [
            (object) ['price' => 100, 'quantity' => 2],
            (object) ['price' => 50.5, 'quantity' => 4],
        ];

        $this->assertSame(402.0, calculate_cart_total($items));
    }

    public function test_generate_order_number(): void
    {
        $orderNumber = generate_order_number();

        $this->assertMatchesRegularExpression('/^ORD-\d{8}-[A-Z0-9]{5}$/', $orderNumber);
    }

    public function test_truncate_text(): void
    {
        $shortText = 'Short';
        $longText = 'This is a long text that exceeds the limit for testing purposes.';

        $this->assertSame('Short', truncate_text($shortText, 20));
        $this->assertSame('This is a…', truncate_text($longText, 9));
        $this->assertSame('This is a...', truncate_text($longText, 9, '...'));
    }

    public function test_is_product_available(): void
    {
        $availableProduct = (object) ['hidden_at' => null];
        $hiddenProduct = (object) ['hidden_at' => now()];

        $this->assertTrue(is_product_available($availableProduct));
        $this->assertFalse(is_product_available($hiddenProduct));
    }
}
