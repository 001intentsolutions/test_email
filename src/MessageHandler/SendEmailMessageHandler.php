<?php

namespace App\MessageHandler;

use App\Entity\Notification;
use App\Message\SendEmailMessage;
use App\Repository\NotificationRepository;
use Psr\Log\LoggerInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Mime\Email;

#[AsMessageHandler]
class SendEmailMessageHandler
{
    public function __construct(
        private readonly MailerInterface $mailer,
        private readonly NotificationRepository $notificationRepository,
        private readonly LoggerInterface $logger
    ) {
    }

    public function __invoke(SendEmailMessage $message): void
    {
        try {
            $email = (new Email())
                ->from($_ENV['MAILER_FROM'] ?? 'noreply@example.com')
                ->to($message->getRecipient())
                ->subject($message->getSubject())
                ->text($message->getBody());

            $this->mailer->send($email);

            $notification = $this->notificationRepository->find($message->getNotificationId());
            if ($notification) {
                $notification->markAsSent();
                $this->notificationRepository->save($notification, true);
            }

            $this->logger->info('Email успешно отправлен', [
                'notificationId' => $message->getNotificationId(),
                'recipient' => $message->getRecipient()
            ]);
        } catch (\Exception $e) {
            $this->logger->error('Ошибка при отправке email', [
                'notificationId' => $message->getNotificationId(),
                'recipient' => $message->getRecipient(),
                'error' => $e->getMessage()
            ]);

            throw $e;
        }
    }
}
