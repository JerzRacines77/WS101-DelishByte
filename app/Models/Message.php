<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A "message" is the start of a conversation (what the customer typed on the Contact page).
 * Everything said after that is stored as a MessageReply.
 */
class Message extends Model
{
    protected $fillable = [
        'user_id', 'name', 'email', 'number', 'message',
        'unread_by_admin', 'unread_by_user', 'submission_token',
    ];

    protected function casts(): array
    {
        return [
            'unread_by_admin' => 'boolean',
            'unread_by_user' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function replies(): HasMany
    {
        return $this->hasMany(MessageReply::class)->orderBy('id');
    }
}
