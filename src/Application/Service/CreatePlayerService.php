<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Domain\Entity\Player;
use App\Domain\Repository\PlayerRepositoryInterface;
use Symfony\Component\Uid\Uuid;

class CreatePlayerService
{
    public function __construct(private readonly PlayerRepositoryInterface $playerRepository)
    {
    }

    public function execute(string $name): Player
    {
        $player = new Player(Uuid::v4()->toRfc4122(), $name);
        $this->playerRepository->save($player);

        return $player;
    }
}
