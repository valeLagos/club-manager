<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Entity\Player;

interface PlayerRepositoryInterface
{
    public function findById(string $id): ?Player;

    public function save(Player $player): void;

    /**
     * @return array{items: Player[], total: int}
     */
    public function findByClubPaginated(string $clubId, ?string $name, int $page, int $pageSize): array;
}
