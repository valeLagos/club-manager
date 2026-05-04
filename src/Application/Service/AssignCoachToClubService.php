<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Application\Notification\NotificationDispatcher;
use App\Domain\Entity\Coach;
use App\Domain\Exception\BusinessRuleException;
use App\Domain\Repository\ClubRepositoryInterface;
use App\Domain\Repository\CoachRepositoryInterface;

class AssignCoachToClubService
{
    public function __construct(
        private readonly CoachRepositoryInterface $coachRepository,
        private readonly ClubRepositoryInterface $clubRepository,
        private readonly NotificationDispatcher $notificationDispatcher,
    ) {
    }

    public function execute(string $coachId, string $clubId, float $salary): Coach
    {
        $coach = $this->coachRepository->findById($coachId);
        if (null === $coach) {
            throw new \InvalidArgumentException("Entrenador '{$coachId}' no encontrado.");
        }

        if (null !== $coach->getClub()) {
            throw new BusinessRuleException('El entrenador ya pertenece a un club. Debe darse de baja primero.', ['current_club_id' => $coach->getClub()->getId()]);
        }

        $club = $this->clubRepository->findById($clubId);
        if (null === $club) {
            throw new \InvalidArgumentException("Club '{$clubId}' no encontrado.");
        }

        $newTotal = $club->getTotalSalaries() + $salary;
        if ($newTotal > $club->getBudget()) {
            throw new BusinessRuleException('El salario supera el límite salarial del club.', ['club_budget' => $club->getBudget(), 'current_salaries' => $club->getTotalSalaries(), 'requested_salary' => $salary, 'would_be_total' => $newTotal]);
        }

        $coach->assignToClub($club, $salary);
        $this->coachRepository->save($coach);

        $this->notificationDispatcher->dispatch('coach.assigned', [
            'coach_id' => $coach->getId(),
            'coach_name' => $coach->getName(),
            'club_id' => $club->getId(),
            'club_name' => $club->getName(),
            'salary' => $salary,
        ]);

        return $coach;
    }
}
