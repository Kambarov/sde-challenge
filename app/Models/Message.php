<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Columns
 *
 * @property int $id
 * @property string $text
 * @property int $author_id
 * @property string $created_at
 * @property string $updated_at
 * @property string $deleted_at
 *
 * Relationships
 * @property User $author
 * @property Collection<Tag> $tags
 * @property Collection<User> $likes
 */
class Message extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'text',
        'author_id',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(
            Tag::class,
            'message_tag',
            'message_id',
            'tag_id'
        )->using(MessageTag::class);
    }

    public function likes(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'message_like',
            'message_id',
            'user_id'
        )->using(MessageLike::class);
    }
}
