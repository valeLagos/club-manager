<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Application\Notification\NotificationDispatcher;
use App\Domain\Entity\Coach;
use App\Domain\Exception\BusinessRuleException;
use App\Domain\Repository\CoachRepositoryInterface;

class RemoveCoachFromClubService
{
    public function __construct(
        private readonly CoachRepositoryInterface $coachRepository,
        private readonly NotificationDispatcher $notificationDispatcher,
    ) {
    }

    public function execute(string $coachId): Coach
    {
        $coach = $this->coachRepository->findById($coachId);
        if (null === $coach) {
            throw new \InvalidArgumentException("Entrenador '{$coachId}' no encontrado.");
        }

        if (null === $coach->getClub()) {
            throw new BusinessRuleException('El entrenador no está asociado a ningún club.');
        }

        $clubName = $coach->getClub()->getName();
        $clubId = $coach->getClub()->getId();

        $coach->removeFromClub();
        $this->coachRepository->save($coach);

        $this->notificationDispatcher->dispatch('coach.removed', [
            'coach_id' => $coach->getId(),
            'coach_name' => $coach->getName(),
            'club_id' => $clubId,
            'club_name' => $clubName,
        ]);

        return $coach;
    }
}
