<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('name', 100);
            $table->string('email', 100);
            $table->string('number', 20);
            $table->string('message', 500);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
