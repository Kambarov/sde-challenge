<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Columns
 *
 * @property int $id
 * @property string $name
 * @property int $user_id
 * @property string $ip_address
 * @property string $user_agent
 * @property string $payload
 * @property string $fcm_token
 * @property string $language
 * @property int $last_activity
 *
 * Relations
 *
 * @property User $user
 */
class Session extends Model
{
    protected $fillable = [
        'name',
        'user_id',
        'ip_address',
        'user_agent',
        'payload',
        'fcm_token',
        'language',
        'last_activity',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
