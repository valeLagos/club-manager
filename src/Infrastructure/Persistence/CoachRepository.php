<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Entity\Coach;
use App\Domain\Repository\CoachRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;

class CoachRepository implements CoachRepositoryInterface
{
    public function __construct(private readonly EntityManagerInterface $em)
    {
    }

    public function findById(string $id): ?Coach
    {
        return $this->em->find(Coach::class, $id);
    }

    public function save(Coach $coach): void
    {
        $this->em->persist($coach);
        $this->em->flush();
    }
}
