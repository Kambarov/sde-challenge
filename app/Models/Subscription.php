<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * Columns
 *
 * @property int $user_id
 * @property int $author_id
 *
 * Relations
 *
 * @property User $user
 * @property User $author
 */
class Subscription extends Pivot
{
    protected $table = 'subscription';

    protected $fillable = [
        'user_id',
        'author_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id', 'id');
    }
}
