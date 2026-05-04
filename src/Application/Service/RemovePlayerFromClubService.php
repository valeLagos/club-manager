<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Application\Notification\NotificationDispatcher;
use App\Domain\Entity\Player;
use App\Domain\Exception\BusinessRuleException;
use App\Domain\Repository\PlayerRepositoryInterface;

class RemovePlayerFromClubService
{
    public function __construct(
        private readonly PlayerRepositoryInterface $playerRepository,
        private readonly NotificationDispatcher $notificationDispatcher,
    ) {
    }

    public function execute(string $playerId): Player
    {
        $player = $this->playerRepository->findById($playerId);
        if (null === $player) {
            throw new \InvalidArgumentException("Jugador '{$playerId}' no encontrado.");
        }

        if (null === $player->getClub()) {
            throw new BusinessRuleException('El jugador no está asociado a ningún club.');
        }

        $clubName = $player->getClub()->getName();
        $clubId = $player->getClub()->getId();

        $player->removeFromClub();
        $this->playerRepository->save($player);

        $this->notificationDispatcher->dispatch('player.removed', [
            'player_id' => $player->getId(),
            'player_name' => $player->getName(),
            'club_id' => $clubId,
            'club_name' => $clubName,
        ]);

        return $player;
    }
}
