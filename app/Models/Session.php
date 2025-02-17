<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;

/**
 * Columns
 *
 * @property int $id
 * @property int $user_id
 * @property string $ip_address
 * @property string $user_agent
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
    use Notifiable;

    protected $fillable = [
        'user_id',
        'ip_address',
        'user_agent',
        'fcm_token',
        'language',
        'last_activity',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function routeNotificationForFirebase(): string
    {
        return $this->fcm_token;
    }
}
