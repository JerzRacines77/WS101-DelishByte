<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MessageReply extends Model
{
    public const UPDATED_AT = null; // only created_at is kept

    protected $table = 'message_replies';

    protected $fillable = ['message_id', 'sender', 'sender_name', 'body', 'submission_token'];

    public function message(): BelongsTo
    {
        return $this->belongsTo(Message::class);
    }
}
