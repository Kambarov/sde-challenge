<?php

namespace App\Services\Users;

use App\Models\User;

class UserService
{
    public function getByEmail(string $email): User
    {
        return User::query()
            ->where('email', $email)
            ->firstOrFail();
    }

    public function createSession(User $user): void
    {
        $user->sessions()->updateOrCreate([
            'fcm_token' => request()->header('X-Fcm-Token')
        ], [
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'language' => request()->header('Accept-Language', config('app.default_language')),
            'last_activity' => now()->timestamp,
        ]);
    }

    public function all(
        int $limit,
        ?string $search = null
    )
    {
        return User::query()
            ->withCount('messages', 'subscribers')
            ->where('id', '<>', request()->user('sanctum')->id)
            ->when($search, fn($query) => $query->where('name', 'like', "%$search%"))
            ->paginate($limit);
    }

    public function subscribe(User $author, int $userId)
    {
        $author->subscribers()->toggle([$userId]);

        return $author->refresh()->loadCount('subscribers', 'messages');
    }
}
