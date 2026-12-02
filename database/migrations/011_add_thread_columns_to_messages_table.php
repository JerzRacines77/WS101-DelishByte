<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->timestamps();                                   // created_at / updated_at (old rows stay NULL)
            $table->boolean('unread_by_admin')->default(false);     // customer wrote something the admin hasn't seen
            $table->boolean('unread_by_user')->default(false);      // admin replied and the customer hasn't seen it
        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropColumn(['created_at', 'updated_at', 'unread_by_admin', 'unread_by_user']);
        });
    }
};
