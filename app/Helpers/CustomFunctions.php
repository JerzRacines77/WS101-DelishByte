<?php

/**
 * Custom helper functions for the Foods application.
 *
 * Autoloaded via the "files" key in composer.json.
 * All functions are project-specific utilities with parameters and return values.
 */

if (! function_exists('format_price')) {
    /**
     * Format a numeric price as a Philippine Peso string.
     *
     * @param  int|float  $amount
     * @return string  e.g. "₱1,250.00"
     */
    function format_price(int|float $amount): string
    {
        return '₱' . number_format((float) $amount, 2);
    }
}

if (! function_exists('calculate_cart_total')) {
    /**
     * Calculate the grand total of a cart item collection.
     *
     * Each item must expose a numeric `price` and `quantity` attribute/property.
     *
     * @param  iterable<object>  $items
     * @return float
     */
    function calculate_cart_total(iterable $items): float
    {
        $total = 0.0;

        foreach ($items as $item) {
            $total += (float) $item->price * (int) $item->quantity;
        }

        return $total;
    }
}

if (! function_exists('generate_order_number')) {
    /**
     * Generate a human-readable order reference number.
     *
     * Format: ORD-YYYYMMDD-XXXXX  (5 random uppercase alphanumeric chars)
     * Example: ORD-20261114-A3K9Z
     *
     * @return string
     */
    function generate_order_number(): string
    {
        $date = now()->format('Ymd');
        $suffix = strtoupper(substr(bin2hex(random_bytes(4)), 0, 5));

        return "ORD-{$date}-{$suffix}";
    }
}

if (! function_exists('truncate_text')) {
    /**
     * Truncate a string to a maximum number of characters, appending an ellipsis.
     *
     * Useful for showing product names or addresses in tight table columns.
     *
     * @param  string  $text
     * @param  int     $limit    Maximum characters before truncation (default 50).
     * @param  string  $append   String appended when truncation occurs (default '…').
     * @return string
     */
    function truncate_text(string $text, int $limit = 50, string $append = '…'): string
    {
        if (mb_strlen($text) <= $limit) {
            return $text;
        }

        return mb_substr($text, 0, $limit) . $append;
    }
}

if (! function_exists('is_product_available')) {
    /**
     * Determine whether a product is currently available for purchase.
     *
     * A product is considered unavailable if its `hidden_at` column is non-null.
     *
     * @param  object  $product  Any object with a `hidden_at` property (e.g. App\Models\Product).
     * @return bool
     */
    function is_product_available(object $product): bool
    {
        return $product->hidden_at === null;
    }
}
