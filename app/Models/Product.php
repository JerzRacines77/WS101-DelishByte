<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public $timestamps = false;

    protected $fillable = ['name', 'category', 'price', 'image', 'hidden_at'];

    protected function casts(): array
    {
        return ['hidden_at' => 'datetime'];
    }

    /** Products customers can see and buy. */
    public function scopeListed(Builder $query): void
    {
        $query->whereNull('hidden_at');
    }

    /** Products the admin has hidden from the menu. */
    public function scopeUnlisted(Builder $query): void
    {
        $query->whereNotNull('hidden_at');
    }
}
