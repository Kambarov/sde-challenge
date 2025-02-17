<?php

namespace App\Channels\Messages;

use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class FirebaseMessage
{
    public string $title;
    public ?string $body = null;
    public ?array $data = [];

    public function title(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function body(string $body): static
    {
        $this->body = $body;

        return $this;
    }

    public function data(array $data): static
    {
        $this->data = $data;

        return $this;
    }

    /**
     * @return CloudMessage
     */
    public function toCloudMessage(): CloudMessage
    {
        return CloudMessage::new()
            ->withNotification(Notification::create($this->title, $this->body))
            ->withData($this->data);
    }
}
