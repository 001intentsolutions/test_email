<?php

namespace App\Controller;

use App\Attribute\RequestBody;
use App\DTO\CreateNotificationRequest;
use App\DTO\NotificationResponse;
use App\Service\NotificationService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/notifications', name: 'api_notifications_')]
class NotificationController extends AbstractController
{
    public function __construct(
        private readonly NotificationService $notificationService
    ) {
    }

    #[Route('', name: 'create', methods: ['POST'])]
    public function create(#[RequestBody] CreateNotificationRequest $createNotificationRequest): JsonResponse
    {
        $notification = $this->notificationService->createNotification($createNotificationRequest);
        $response = NotificationResponse::fromEntity($notification);

        return $this->json($response, Response::HTTP_CREATED);
    }

    #[Route('', name: 'list', methods: ['GET'])]
    public function list(): JsonResponse
    {
        $notifications = $this->notificationService->getAllNotifications();
        $response = NotificationResponse::fromEntities($notifications);

        return $this->json($response);
    }

    #[Route('/{id}/send', name: 'send', methods: ['POST'])]
    public function send(int $id): JsonResponse
    {
        $notification = $this->notificationService->sendNotification($id);
        $response = NotificationResponse::fromEntity($notification);

        return $this->json($response);
    }
}

