<?php

declare(strict_types=1);

namespace App\Application\Notification;

interface NotificationChannelInterface
{
    /**
     * @param array<string, mixed> $context
     */
    public function notify(string $event, array $context): void;
}
