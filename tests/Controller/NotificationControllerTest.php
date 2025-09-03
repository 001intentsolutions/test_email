<?php

namespace App\Tests\Controller;

use App\Entity\Notification;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

class NotificationControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private mixed $entityManager;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->entityManager = static::getContainer()->get(EntityManagerInterface::class);

        $this->runMigrations();

        $this->entityManager->createQuery('DELETE FROM App\Entity\Notification')->execute();
        $this->entityManager->flush();
    }

    private function runMigrations(): void
    {
        $connection = $this->entityManager->getConnection();
        $schemaManager = $connection->createSchemaManager();

        $tables = $schemaManager->listTableNames();

        if (!in_array('notification', $tables)) {
            $metadata = $this->entityManager->getMetadataFactory()->getAllMetadata();

            if (!empty($metadata)) {
                $schemaTool = new SchemaTool($this->entityManager);
                $schemaTool->createSchema($metadata);
            }
        }
    }

    public function testCreateNotificationSuccess(): void
    {
        $notificationData = [
            'recipient' => 'test@example.com',
            'subject' => 'Test Subject',
            'body' => 'Test Body Content'
        ];

        $this->client->request(
            'POST',
            '/api/notifications',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_ACCEPT' => 'application/json'],
            json_encode($notificationData)
        );

        $this->assertResponseStatusCodeSame(Response::HTTP_CREATED);

        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertArrayHasKey('id', $responseData);
        $this->assertArrayHasKey('recipient', $responseData);
        $this->assertArrayHasKey('subject', $responseData);
        $this->assertArrayHasKey('body', $responseData);
        $this->assertArrayHasKey('status', $responseData);
        $this->assertArrayHasKey('createdAt', $responseData);

        $this->assertEquals('test@example.com', $responseData['recipient']);
        $this->assertEquals('Test Subject', $responseData['subject']);
        $this->assertEquals('Test Body Content', $responseData['body']);
        $this->assertEquals('pending', $responseData['status']);
    }

    public function testCreateNotificationMissingFields(): void
    {
        $notificationData = [
            'recipient' => 'test@example.com'
        ];

        $this->client->request(
            'POST',
            '/api/notifications',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_ACCEPT' => 'application/json'],
            json_encode($notificationData)
        );

        $this->assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
    }

    public function testGetAllNotificationsWithData(): void
    {
        $notification1 = new Notification();
        $notification1->setRecipient('user1@example.com');
        $notification1->setSubject('Subject 1');
        $notification1->setBody('Body 1');
        $notification1->setStatus('pending');

        $notification2 = new Notification();
        $notification2->setRecipient('user2@example.com');
        $notification2->setSubject('Subject 2');
        $notification2->setBody('Body 2');
        $notification2->setStatus('sent');

        $this->entityManager->persist($notification1);
        $this->entityManager->persist($notification2);
        $this->entityManager->flush();

        $this->client->request('GET', '/api/notifications');

        $this->assertResponseIsSuccessful();

        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertIsArray($responseData);
        $this->assertCount(2, $responseData);

        $this->assertEquals('user1@example.com', $responseData[0]['recipient']);
        $this->assertEquals('Subject 1', $responseData[0]['subject']);
        $this->assertEquals('Body 1', $responseData[0]['body']);
        $this->assertEquals('pending', $responseData[0]['status']);

        $this->assertEquals('user2@example.com', $responseData[1]['recipient']);
        $this->assertEquals('Subject 2', $responseData[1]['subject']);
        $this->assertEquals('Body 2', $responseData[1]['body']);
        $this->assertEquals('sent', $responseData[1]['status']);
    }

    public function testSendNotificationSuccess(): void
    {
        $notification = new Notification();
        $notification->setRecipient('test@example.com');
        $notification->setSubject('Test Subject');
        $notification->setBody('Test Body');
        $notification->setStatus('pending');

        $this->entityManager->persist($notification);
        $this->entityManager->flush();

        $notificationId = $notification->getId();

        $this->client->request('POST', "/api/notifications/{$notificationId}/send");

        $this->assertResponseIsSuccessful();

        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertEquals('sent', $responseData['status']);
        $this->assertNotNull($responseData['sentAt']);

        $this->entityManager->clear();
        $updatedNotification = $this->entityManager->getRepository(Notification::class)->find($notificationId);
        $this->assertEquals('sent', $updatedNotification->getStatus());
        $this->assertNotNull($updatedNotification->getSentAt());
    }

    public function testSendNotificationAlreadySent(): void
    {
        $notification = new Notification();
        $notification->setRecipient('test@example.com');
        $notification->setSubject('Test Subject');
        $notification->setBody('Test Body');
        $notification->setStatus('sent');
        $notification->setSentAt(new \DateTimeImmutable());

        $this->entityManager->persist($notification);
        $this->entityManager->flush();

        $notificationId = $notification->getId();

        $this->client->request('POST', "/api/notifications/{$notificationId}/send");

        $this->assertResponseStatusCodeSame(Response::HTTP_INTERNAL_SERVER_ERROR);
    }
}
