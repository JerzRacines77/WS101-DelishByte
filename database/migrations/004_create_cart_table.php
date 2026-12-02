<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('pid');      // product id
            $table->string('name', 100);
            $table->unsignedInteger('price');
            $table->unsignedInteger('quantity');
            $table->string('image');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart');
    }
};
