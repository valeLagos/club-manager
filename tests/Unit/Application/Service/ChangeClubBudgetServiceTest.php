<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Service;

use App\Application\Service\ChangeClubBudgetService;
use App\Domain\Entity\Club;
use App\Domain\Entity\Player;
use App\Domain\Exception\BusinessRuleException;
use App\Domain\Repository\ClubRepositoryInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class ChangeClubBudgetServiceTest extends TestCase
{
    private ClubRepositoryInterface&MockObject $clubRepository;
    private ChangeClubBudgetService $service;

    protected function setUp(): void
    {
        $this->clubRepository = $this->createMock(ClubRepositoryInterface::class);
        $this->service = new ChangeClubBudgetService($this->clubRepository);
    }

    public function testChangesBudgetSuccessfully(): void
    {
        $club = new Club('club-1', 'Real Madrid', 1_000_000.0);
        $this->clubRepository->method('findById')->willReturn($club);
        $this->clubRepository->expects($this->once())->method('save');

        $result = $this->service->execute('club-1', 2_000_000.0);

        $this->assertSame(2_000_000.0, $result->getBudget());
    }

    public function testThrowsWhenBudgetBelowCurrentSalaries(): void
    {
        $this->expectException(BusinessRuleException::class);
        $this->expectExceptionMessage('por debajo de la suma de salarios');

        // Creamos un club y le asignamos un jugador con salario 500k
        $club = new Club('club-1', 'Real Madrid', 1_000_000.0);
        $player = new Player('player-1', 'Bellingham');
        $player->assignToClub($club, 500_000.0);

        $this->clubRepository->method('findById')->willReturn($club);

        // Intentamos bajar el presupuesto a 100k (por debajo de los 500k de salarios)
        $this->service->execute('club-1', 100_000.0);
    }

    public function testThrowsWhenClubNotFound(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->clubRepository->method('findById')->willReturn(null);

        $this->service->execute('nonexistent', 1_000_000.0);
    }
}
