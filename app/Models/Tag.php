<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Columns
 *
 * @property int $id
 * @property string $name
 * @property string $created_at
 * @property string $updated_at
 * @property string $deleted_at
 *
 * Relations
 *
 * @property Collection<Message> $messages
 */
class Tag extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'name',
    ];

    public function messages()
    {
        return $this->belongsToMany(
            Message::class,
            'message_tag',
            'tag_id',
            'message_id'
        )->using(MessageTag::class);
    }

    public function name(): Attribute
    {
        return Attribute::set(fn($value) => strtolower($value));
    }
}
