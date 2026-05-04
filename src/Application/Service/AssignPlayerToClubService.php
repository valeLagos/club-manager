<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Application\Notification\NotificationDispatcher;
use App\Domain\Entity\Player;
use App\Domain\Exception\BusinessRuleException;
use App\Domain\Repository\ClubRepositoryInterface;
use App\Domain\Repository\PlayerRepositoryInterface;

class AssignPlayerToClubService
{
    public function __construct(
        private readonly PlayerRepositoryInterface $playerRepository,
        private readonly ClubRepositoryInterface $clubRepository,
        private readonly NotificationDispatcher $notificationDispatcher,
    ) {
    }

    public function execute(string $playerId, string $clubId, float $salary): Player
    {
        $player = $this->playerRepository->findById($playerId);
        if (null === $player) {
            throw new \InvalidArgumentException("Jugador '{$playerId}' no encontrado.");
        }

        if (null !== $player->getClub()) {
            throw new BusinessRuleException('El jugador ya pertenece a un club. Debe darse de baja primero.', ['current_club_id' => $player->getClub()->getId()]);
        }

        $club = $this->clubRepository->findById($clubId);
        if (null === $club) {
            throw new \InvalidArgumentException("Club '{$clubId}' no encontrado.");
        }

        $newTotal = $club->getTotalSalaries() + $salary;
        if ($newTotal > $club->getBudget()) {
            throw new BusinessRuleException('El salario supera el límite salarial del club.', ['club_budget' => $club->getBudget(), 'current_salaries' => $club->getTotalSalaries(), 'requested_salary' => $salary, 'would_be_total' => $newTotal]);
        }

        $player->assignToClub($club, $salary);
        $this->playerRepository->save($player);

        $this->notificationDispatcher->dispatch('player.assigned', [
            'player_id' => $player->getId(),
            'player_name' => $player->getName(),
            'club_id' => $club->getId(),
            'club_name' => $club->getName(),
            'salary' => $salary,
        ]);

        return $player;
    }
}
