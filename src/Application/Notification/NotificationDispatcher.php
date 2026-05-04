<?php

declare(strict_types=1);

namespace App\Application\Notification;

/**
 * Dispatcher que itera sobre todos los canales registrados (Strategy + Composite).
 * Para añadir un nuevo canal basta con implementar NotificationChannelInterface
 * y etiquetarlo con app.notification_channel (o usar autoconfigure).
 */
class NotificationDispatcher
{
    /** @param iterable<NotificationChannelInterface> $channels */
    public function __construct(private readonly iterable $channels)
    {
    }

    /** @param array<string, mixed> $context */
    public function dispatch(string $event, array $context): void
    {
        foreach ($this->channels as $channel) {
            $channel->notify($event, $context);
        }
    }
}
