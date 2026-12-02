<?php

namespace App\Models;

use App\Support\Avatars;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $table = 'admin';

    public $timestamps = false;

    protected $fillable = ['name', 'password', 'avatar'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    /** $admin->avatar_url : web address of the profile picture, or null. */
    protected function avatarUrl(): Attribute
    {
        return Attribute::get(fn () => Avatars::url($this->avatar));
    }
}
