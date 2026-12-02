<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('name', 100);
            $table->string('number', 20);           // old column was 10 chars, too short for 09XXXXXXXXX
            $table->string('email', 100);
            $table->string('method', 50);
            $table->string('address', 500);
            $table->text('total_products');
            $table->unsignedInteger('total_price');
            $table->date('placed_on')->nullable();  // filled automatically by the Order model
            $table->string('payment_status', 20)->default('pending');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
