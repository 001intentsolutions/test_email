<?php

namespace App\DTO;

use App\Entity\Notification;

readonly class NotificationResponse
{
    public int $id;
    public string $recipient;
    public string $subject;
    public string $body;
    public string $status;
    public string $createdAt;
    public ?string $sentAt;

    public function __construct(Notification $notification)
    {
        $this->id = $notification->getId();
        $this->recipient = $notification->getRecipient();
        $this->subject = $notification->getSubject();
        $this->body = $notification->getBody();
        $this->status = $notification->getStatus();
        $this->createdAt = $notification->getCreatedAt()->format('Y-m-d H:i:s');
        $this->sentAt = $notification->getSentAt()?->format('Y-m-d H:i:s');
    }

    public static function fromEntity(Notification $notification): self
    {
        return new self($notification);
    }

    /**
     * @param Notification[] $notifications
     * @return self[]
     */
    public static function fromEntities(array $notifications): array
    {
        return array_map(fn(Notification $notification) => new self($notification), $notifications);
    }
}

