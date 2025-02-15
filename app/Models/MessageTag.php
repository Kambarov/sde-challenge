<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * Columns
 *
 * @property int $message_id
 * @property int $tag_id
 *
 * Relations
 *
 * @property Message $message
 * @property Tag $tag
 */
class MessageTag extends Pivot
{
    protected $table = 'message_tag';

    protected $fillable = [
        'message_id',
        'tag_id',
    ];

    public function message(): BelongsTo
    {
        return $this->belongsTo(Message::class);
    }

    public function tag(): BelongsTo
    {
        return $this->belongsTo(Tag::class);
    }
}
