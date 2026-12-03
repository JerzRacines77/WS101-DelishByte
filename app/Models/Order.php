<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Facades\DB;

/**
 * @property-read User|null $user
 */
class Order extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id', 'name', 'number', 'email', 'method', 'address',
        'total_products', 'total_price', 'placed_on', 'payment_status', 'cleared_at',
    ];

    protected function casts(): array
    {
        return [
            'placed_on'  => 'date',
            'cleared_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // The order date is the shop's local date (Philippines). Using the server's UTC date
        // would stamp orders made between midnight and 8 am with the previous day, which
        // would put them in the wrong day when you filter History by date.
        static::creating(function (Order $order) {
            $order->placed_on ??= now('Asia/Manila')->toDateString();
        });
    }

    /** Orders shown on the admin Orders page. */
    public function scopeActive(Builder $query): void
    {
        $query->whereNull('cleared_at');
    }

    /** Cleared orders: the permanent record shown on the admin History page. */
    public function scopeArchived(Builder $query): void
    {
        $query->whereNotNull('cleared_at');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function relatedRecordsQuery(): QueryBuilder
    {
        return DB::table('orders')
            ->join('users', 'users.id', '=', 'orders.user_id')
            ->leftJoin('order_items', 'order_items.order_id', '=', 'orders.id')
            ->leftJoin('products', 'products.id', '=', 'order_items.product_id')
            ->select([
                'orders.id',
                'orders.name',
                'orders.user_id',
                'orders.total_price',
                'orders.payment_status',
                'orders.placed_on',
                'orders.cleared_at',
                'orders.address',
                'orders.number',
                'orders.email',
                'orders.method',
                'users.name as customer_name',
                'products.name as product_name',
                'order_items.quantity',
                'order_items.price',
            ])
            ->orderByDesc('orders.id');
    }
}
