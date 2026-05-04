<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Entity\Coach;

interface CoachRepositoryInterface
{
    public function findById(string $id): ?Coach;

    public function save(Coach $coach): void;
}
