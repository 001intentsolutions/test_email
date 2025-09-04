<?php

namespace App\Service;

use App\DTO\CreateNotificationRequest;
use App\Entity\Notification;
use App\Message\SendEmailMessage;
use App\Repository\NotificationRepository;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;

readonly class NotificationService
{
    public function __construct(
        private NotificationRepository $notificationRepository,
        private MessageBusInterface $messageBus,
    ) {
    }

    public function createNotification(CreateNotificationRequest $request): Notification
    {
        $notification = new Notification();
        $notification->setRecipient($request->recipient);
        $notification->setSubject($request->subject);
        $notification->setBody($request->body);

        $this->notificationRepository->save($notification, true);

        return $notification;
    }

    public function getAllNotifications(): array
    {
        return $this->notificationRepository->findAll();
    }

    public function getNotificationById(int $id): ?Notification
    {
        return $this->notificationRepository->find($id);
    }

    public function sendNotification(int $id): Notification
    {
        $notification = $this->getNotificationById($id);

        if (!$notification) {
            throw new \InvalidArgumentException('Notification with ID ' . $id . ' not found');
        }

        if ($notification->isSent()) {
            throw new \InvalidArgumentException('Notification already sent', Response::HTTP_BAD_REQUEST);
        }

        $message = new SendEmailMessage(
            $notification->getId(),
            $notification->getRecipient(),
            $notification->getSubject(),
            $notification->getBody()
        );

        $this->messageBus->dispatch($message);

        return $notification;
    }
}

