# Email Notification API with Queue System

## Overview

This project implements an email notification system using Symfony Messenger with database queue and Mailhog for email testing.

## Key Features

- **Queue-based email sending** using Symfony Messenger
- **Database queue** for reliable message processing
- **Mailhog integration** for email testing in development
- **RESTful API** for notification management
- **Swagger/OpenAPI documentation** for API testing

## Architecture

- `SendEmailMessage` - Message class for queue
- `SendEmailMessageHandler` - Message handler that processes emails
- `NotificationService` - Service that dispatches messages to queue
- Database queue using Doctrine transport

## Quick Start

### 1. Start Services
```bash
docker compose up
```

### 2. Run Database Migrations (inside php-apache-dev container)
```bash
docker exec -it test_email-php-apache-dev-1 php bin/console doctrine:migrations:migrate
```

### 3. Start Message Consumer (inside php-apache-dev container)
```bash
docker exec -it test_email-php-apache-dev-1 php bin/console messenger:consume async -vv
```

## Alternative: Enter Container First
```bash
# Enter the container
docker exec -it test_email-php-apache-dev-1 bash

# Then run commands inside container
php bin/console doctrine:migrations:migrate
php bin/console messenger:consume async -vv
```

## API Documentation

**Swagger/OpenAPI documentation is available at:**
- http://localhost/api/doc

Use this interface to:
- Explore available endpoints
- Test API calls directly
- View request/response schemas
- Understand API structure

## API Endpoints

- `POST /api/notifications` - Create notification
- `GET /api/notifications` - List notifications  
- `POST /api/notifications/{id}/send` - Send notification (adds to queue)

## Testing

1. Create notification via API
2. Send notification (message goes to queue)
3. Check Mailhog web interface at http://localhost:8025
4. Verify email was sent and notification status updated

## Configuration

- Mailer DSN: `smtp://mailhog:1025`
- Queue transport: `doctrine://default?queue_name=async`
- Failed messages: `doctrine://default?queue_name=failed`


