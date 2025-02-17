<?php

namespace App\Notifications\Messages;

use App\Channels\FirebaseChannel;
use App\Channels\Messages\FirebaseMessage;
use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MessageCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public string $url;

    /**
     * Create a new notification instance.
     */
    public function __construct(public readonly Message $message)
    {
        $this->onQueue('notifications');
        $this->url = url('/messages/' . $message->id); // Imagine this the url to the Frontend message page
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', FirebaseChannel::class];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(trans('app.notifications.messages.new message'))
            ->line(trans('app.notifications.messages.message created', [
                'name' => $notifiable->name,
                'author' => $this->message->author->name,
            ]))
            ->action(trans('app.notifications.messages.check this out'), $this->url);
    }

    /**
     * @param object $notifiable
     * @return FirebaseMessage
     */
    public function toFirebase(object $notifiable): FirebaseMessage
    {
        return (new FirebaseMessage)
            ->title(trans('app.notifications.messages.message created', [
                'name' => $notifiable->name,
                'author' => $this->message->author->name,
            ]))
            ->body($this->message->text);
    }
}
