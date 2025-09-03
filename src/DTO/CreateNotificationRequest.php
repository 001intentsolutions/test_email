<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class CreateNotificationRequest
{
    #[Assert\NotBlank(message: 'Email получателя обязателен')]
    #[Assert\Email(message: 'Неверный формат email')]
    public string $recipient;

    #[Assert\NotBlank(message: 'Тема письма обязательна')]
    #[Assert\Length(max: 255, maxMessage: 'Тема письма не может быть длиннее {{ limit }} символов')]
    public string $subject;

    #[Assert\NotBlank(message: 'Содержание письма обязательно')]
    public string $body;

    public function getRecipient(): string
    {
        return $this->recipient;
    }

    public function setRecipient(string $recipient): void
    {
        $this->recipient = $recipient;
    }

    public function getSubject(): string
    {
        return $this->subject;
    }

    public function setSubject(string $subject): void
    {
        $this->subject = $subject;
    }

    public function getBody(): string
    {
        return $this->body;
    }

    public function setBody(string $body): void
    {
        $this->body = $body;
    }
}

