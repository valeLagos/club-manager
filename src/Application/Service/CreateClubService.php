<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Domain\Entity\Club;
use App\Domain\Repository\ClubRepositoryInterface;
use Symfony\Component\Uid\Uuid;

class CreateClubService
{
    public function __construct(private readonly ClubRepositoryInterface $clubRepository)
    {
    }

    public function execute(string $name, float $budget): Club
    {
        $club = new Club(Uuid::v4()->toRfc4122(), $name, $budget);
        $this->clubRepository->save($club);

        return $club;
    }
}
