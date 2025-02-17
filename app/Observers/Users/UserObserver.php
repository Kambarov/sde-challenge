<?php

namespace App\Observers\Users;

use App\Models\User;

class UserObserver
{
    public function creating(User $user): void
    {
        $user->setVerificationCode();
    }

    public function deleting(User $user): void
    {
        $user->dismissEmail();
    }
}
