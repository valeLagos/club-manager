<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Domain\Entity\Club;
use App\Domain\Exception\BusinessRuleException;
use App\Domain\Repository\ClubRepositoryInterface;

class ChangeClubBudgetService
{
    public function __construct(private readonly ClubRepositoryInterface $clubRepository)
    {
    }

    public function execute(string $clubId, float $newBudget): Club
    {
        $club = $this->clubRepository->findById($clubId);
        if (null === $club) {
            throw new \InvalidArgumentException("Club '{$clubId}' no encontrado.");
        }

        $totalSalaries = $club->getTotalSalaries();
        if ($newBudget < $totalSalaries) {
            throw new BusinessRuleException('No se puede reducir el presupuesto por debajo de la suma de salarios activos.', ['current_salaries' => $totalSalaries, 'requested_budget' => $newBudget]);
        }

        $club->setBudget($newBudget);
        $this->clubRepository->save($club);

        return $club;
    }
}
