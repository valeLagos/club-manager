<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Entity\Club;
use App\Domain\Repository\ClubRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;

class ClubRepository implements ClubRepositoryInterface
{
    public function __construct(private readonly EntityManagerInterface $em)
    {
    }

    public function findById(string $id): ?Club
    {
        return $this->em->find(Club::class, $id);
    }

    public function save(Club $club): void
    {
        $this->em->persist($club);
        $this->em->flush();
    }
}
