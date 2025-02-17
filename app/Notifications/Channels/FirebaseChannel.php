<?php

namespace App\Channels;

use App\Channels\Messages\FirebaseMessage;
use Illuminate\Notifications\Notification;
use Kreait\Firebase\Contract\Messaging;

class FirebaseChannel extends Notification
{
    public function __construct(protected Messaging $messaging)
    {
    }

    /**
     * Send the given notification.
     */
    public function send(object $notifiable, Notification $notification): void
    {
        $notifiable->load('sessions');

        /** @var FirebaseMessage $message */
        $message = $notification->toFirebase($notifiable);

        foreach ($notifiable->sessions as $session) {
            if ( !($token = $session->routeNotificationFor(self::name(), $notification)) ) {
                return;
            }

            $this->messaging->send(
                $message->toCloudMessage()
                    ->toToken($token)
            );
        }
    }

    /**
     * @return string
     */
    public static function name(): string
    {
        return 'Firebase';
    }
}
