<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ForeignKeyIntegrityTest extends TestCase
{
    public function test_related_tables_define_expected_foreign_keys(): void
    {
        if (! extension_loaded('pdo_sqlite')) {
            $this->markTestSkipped('SQLite driver is not available in this environment.');
        }

        $migrationFile = database_path('migrations/015_add_foreign_keys_to_relations.php');

        $this->assertFileExists($migrationFile, 'The foreign-key migration should exist before the schema integrity check runs.');

        Schema::dropIfExists('cart');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('products');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table) {
            $table->id();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
        });

        Schema::create('cart', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('pid');
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
        });

        $migration = require $migrationFile;
        $migration->up();

        $cartFks = collect(DB::select("PRAGMA foreign_key_list('cart')"));
        $orderFks = collect(DB::select("PRAGMA foreign_key_list('orders')"));
        $messageFks = collect(DB::select("PRAGMA foreign_key_list('messages')"));

        $this->assertTrue($cartFks->contains(fn ($row) => ($row->from ?? null) === 'user_id' && ($row->table ?? null) === 'users'));
        $this->assertTrue($cartFks->contains(fn ($row) => ($row->from ?? null) === 'pid' && ($row->table ?? null) === 'products'));
        $this->assertTrue($orderFks->contains(fn ($row) => ($row->from ?? null) === 'user_id' && ($row->table ?? null) === 'users'));
        $this->assertTrue($messageFks->contains(fn ($row) => ($row->from ?? null) === 'user_id' && ($row->table ?? null) === 'users'));
    }
}
