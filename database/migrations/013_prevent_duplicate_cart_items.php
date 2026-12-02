<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $duplicateGroups = DB::table('cart')
            ->select('user_id', 'pid')
            ->groupBy('user_id', 'pid')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicateGroups as $group) {
            $rows = DB::table('cart')
                ->where('user_id', $group->user_id)
                ->where('pid', $group->pid)
                ->orderBy('id')
                ->pluck('id');

            if ($rows->count() > 1) {
                $quantity = (int) DB::table('cart')
                    ->where('user_id', $group->user_id)
                    ->where('pid', $group->pid)
                    ->sum('quantity');

                DB::table('cart')->where('id', $rows->first())->update([
                    'quantity' => min($quantity, 99),
                ]);
                DB::table('cart')->whereIn('id', $rows->slice(1))->delete();
            }
        }

        DB::table('cart')->orderBy('id')->chunkById(100, function ($items) {
            foreach ($items as $item) {
                $product = DB::table('products')->where('id', $item->pid)->first();
                if ($product) {
                    DB::table('cart')->where('id', $item->id)->update([
                        'name' => $product->name,
                        'price' => $product->price,
                        'image' => $product->image,
                    ]);
                }
            }
        });

        Schema::table('cart', function (Blueprint $table) {
            $table->unique(['user_id', 'pid'], 'cart_user_product_unique');
        });
    }

    public function down(): void
    {
        Schema::table('cart', function (Blueprint $table) {
            $table->dropUnique('cart_user_product_unique');
        });
    }
};
