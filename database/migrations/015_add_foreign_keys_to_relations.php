<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $userIds = DB::table('users')->pluck('id')->all();
        $productIds = DB::table('products')->pluck('id')->all();

        if ($userIds !== []) {
            DB::table('cart')->whereNotIn('user_id', $userIds)->delete();
            DB::table('orders')->whereNotIn('user_id', $userIds)->delete();
            DB::table('messages')->whereNotIn('user_id', $userIds)->delete();
        } else {
            DB::table('cart')->delete();
            DB::table('orders')->delete();
            DB::table('messages')->delete();
        }

        if ($productIds !== []) {
            DB::table('cart')->whereNotIn('pid', $productIds)->delete();
        } else {
            DB::table('cart')->delete();
        }

        Schema::table('cart', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('pid')->references('id')->on('products')->cascadeOnDelete()->cascadeOnUpdate();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete()->cascadeOnUpdate();
        });

        Schema::table('messages', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::table('cart', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['pid']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('messages', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });
    }
};
