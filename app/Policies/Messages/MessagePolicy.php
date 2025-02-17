<?php

namespace App\Policies\Messages;

use App\Models\Message;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class MessagePolicy
{
    /**
     * Determine whether the user can update the model.
     */
    public function like(User $user, Message $message): Response
    {
        return $user->id !== $message->author_id
            ? Response::allow()
            : Response::denyWithStatus(status: 403);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Message $message): Response
    {
        return $user->id === $message->author_id
            ? Response::allow()
            : Response::denyWithStatus(status: 403);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Message $message): Response
    {
        return $user->id === $message->author_id
            ? Response::allow()
            : Response::denyWithStatus(status: 403);
    }
}
