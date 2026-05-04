<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Entity\Player;
use App\Domain\Repository\PlayerRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;

class PlayerRepository implements PlayerRepositoryInterface
{
    public function __construct(private readonly EntityManagerInterface $em)
    {
    }

    public function findById(string $id): ?Player
    {
        return $this->em->find(Player::class, $id);
    }

    public function save(Player $player): void
    {
        $this->em->persist($player);
        $this->em->flush();
    }

    public function findByClubPaginated(string $clubId, ?string $name, int $page, int $pageSize): array
    {
        $qb = $this->em->createQueryBuilder()
            ->select('p')
            ->from(Player::class, 'p')
            ->where('p.club = :clubId')
            ->setParameter('clubId', $clubId)
            ->orderBy('p.name', 'ASC');

        if (null !== $name && '' !== $name) {
            $qb->andWhere('p.name LIKE :name')
               ->setParameter('name', '%'.$name.'%');
        }

        $total = (clone $qb)->select('COUNT(p.id)')->getQuery()->getSingleScalarResult();

        $items = $qb
            ->setFirstResult(($page - 1) * $pageSize)
            ->setMaxResults($pageSize)
            ->getQuery()
            ->getResult();

        return ['items' => $items, 'total' => (int) $total];
    }
}
