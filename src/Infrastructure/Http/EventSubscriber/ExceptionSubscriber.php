<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\EventSubscriber;

use App\Domain\Exception\BusinessRuleException;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\KernelEvents;

class ExceptionSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [KernelEvents::EXCEPTION => ['onKernelException', 10]];
    }

    public function onKernelException(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();

        if ($exception instanceof BusinessRuleException) {
            $event->setResponse(new JsonResponse([
                'code' => 'BUSINESS_RULE_VIOLATION',
                'message' => $exception->getMessage(),
                'details' => $exception->getDetails(),
            ], Response::HTTP_BAD_REQUEST));

            return;
        }

        if ($exception instanceof \InvalidArgumentException) {
            $event->setResponse(new JsonResponse([
                'code' => 'NOT_FOUND',
                'message' => $exception->getMessage(),
            ], Response::HTTP_NOT_FOUND));

            return;
        }
    }
}
