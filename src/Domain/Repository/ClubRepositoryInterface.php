<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Entity\Club;

interface ClubRepositoryInterface
{
    public function findById(string $id): ?Club;

    public function save(Club $club): void;
}
