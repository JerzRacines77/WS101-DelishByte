<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class OrderItemsFeatureTest extends TestCase
{
    public function test_order_items_table_exists_for_order_details(): void
    {
        $this->assertTrue(Schema::hasTable('order_items'));
    }
}
