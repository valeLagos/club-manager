<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Domain\Entity\Coach;
use App\Domain\Repository\CoachRepositoryInterface;
use Symfony\Component\Uid\Uuid;

class CreateCoachService
{
    public function __construct(private readonly CoachRepositoryInterface $coachRepository)
    {
    }

    public function execute(string $name): Coach
    {
        $coach = new Coach(Uuid::v4()->toRfc4122(), $name);
        $this->coachRepository->save($coach);

        return $coach;
    }
}
