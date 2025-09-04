<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class CreateNotificationRequest
{
    #[Assert\NotBlank(message: 'Recipient email is required')]
    #[Assert\Email(message: 'Invalid email format')]
    public string $recipient;

    #[Assert\NotBlank(message: 'Email subject is required')]
    #[Assert\Length(max: 255, maxMessage: 'Email subject cannot be longer than {{ limit }} characters')]
    public string $subject;

    #[Assert\NotBlank(message: 'Email body is required')]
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

