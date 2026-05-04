<?php

declare(strict_types=1);

namespace App\Infrastructure\Notification;

use App\Application\Notification\NotificationChannelInterface;
use Psr\Log\LoggerInterface;

/**
 * Canal de notificación por log.
 * Futuras implementaciones (Email, SMS, WhatsApp) solo deben
 * implementar NotificationChannelInterface y registrarse como servicio.
 */
class LogNotificationChannel implements NotificationChannelInterface
{
    public function __construct(private readonly LoggerInterface $logger)
    {
    }

    /** @param array<string, mixed> $context */
    public function notify(string $event, array $context): void
    {
        $this->logger->info(sprintf('[Notification] Event: %s', $event), $context);
    }
}
