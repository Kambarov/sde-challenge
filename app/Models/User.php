<?php

namespace App\Models;

use App\Observers\Users\UserObserver;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

/**
 * Columns
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property string $verification_code
 * @property string|null $email_verified_at
 * @property string $created_at
 * @property string $updated_at
 * @property string|null $deleted_at
 *
 * Relations
 *
 * @property Collection<Message> $messages
 * @property Collection<User> $subscribers
 * @property Collection<Session> $sessions
 */
#[ObservedBy([UserObserver::class])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasApiTokens, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'author_id', 'id');
    }

    public function subscribers(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'subscription',
            'author_id',
            'user_id'
        )->using(Subscription::class);
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(Session::class, 'user_id', 'id');
    }


    public function setVerificationCode(): static
    {
        $this->verification_code = Str::random(6);

        return $this;
    }

    public function dismissEmail(): static
    {
        $this->email = sprintf('%s_%s', $this->email, time());

        return $this;
    }

    public function email(): Attribute
    {
        return Attribute::set(fn($value) => strtolower($value));
    }

    public function password(): Attribute
    {
        return Attribute::set(fn($value) => bcrypt($value));
    }
}
