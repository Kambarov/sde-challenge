<?php

namespace App\Listeners\Messages;

use App\Events\Messages\MessageCreated;
use App\Notifications\Messages\MessageCreatedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;

class NotifySubscribers implements ShouldQueue, ShouldQueueAfterCommit
{
//    public function viaQueue(): string
//    {
//        return 'notifications';
//    }

    /**
     * Handle the event.
     */
    public function handle(MessageCreated $event): void
    {
        $event->message->author->load('subscribers');

        foreach ($event->message->author->subscribers as $subscriber) {
            $subscriber->notify(new MessageCreatedNotification($event->message));
        }
    }

    /**
     * Determine whether the listener should be queued.
     */
    public function shouldQueue(MessageCreated $event): bool
    {
        return $event->message->author->subscribers()->count() >= 50;
    }
}
