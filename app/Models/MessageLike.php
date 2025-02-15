<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * Columns
 *
 * @property int $message_id
 * @property int $user_id
 *
 * Relations
 *
 * @property User $user
 * @property Message $message
 */
class MessageLike extends Pivot
{
    protected $table = 'message_like';
    protected $fillable = [
        'message_id',
        'user_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function message(): BelongsTo
    {
        return $this->belongsTo(Message::class);
    }
}
