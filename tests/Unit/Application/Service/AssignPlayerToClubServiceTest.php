<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Service;

use App\Application\Notification\NotificationDispatcher;
use App\Application\Service\AssignPlayerToClubService;
use App\Domain\Entity\Club;
use App\Domain\Entity\Player;
use App\Domain\Exception\BusinessRuleException;
use App\Domain\Repository\ClubRepositoryInterface;
use App\Domain\Repository\PlayerRepositoryInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class AssignPlayerToClubServiceTest extends TestCase
{
    private PlayerRepositoryInterface&MockObject $playerRepository;
    private ClubRepositoryInterface&MockObject $clubRepository;
    private NotificationDispatcher&MockObject $notificationDispatcher;
    private AssignPlayerToClubService $service;

    protected function setUp(): void
    {
        $this->playerRepository = $this->createMock(PlayerRepositoryInterface::class);
        $this->clubRepository = $this->createMock(ClubRepositoryInterface::class);
        $this->notificationDispatcher = $this->createMock(NotificationDispatcher::class);

        $this->service = new AssignPlayerToClubService(
            $this->playerRepository,
            $this->clubRepository,
            $this->notificationDispatcher,
        );
    }

    public function testAssignsPlayerSuccessfully(): void
    {
        $club = new Club('club-1', 'Real Madrid', 1_000_000.0);
        $player = new Player('player-1', 'Bellingham');

        $this->playerRepository->method('findById')->willReturn($player);
        $this->clubRepository->method('findById')->willReturn($club);
        $this->playerRepository->expects($this->once())->method('save');
        $this->notificationDispatcher->expects($this->once())->method('dispatch');

        $result = $this->service->execute('player-1', 'club-1', 50_000.0);

        $this->assertSame($club, $result->getClub());
        $this->assertSame(50_000.0, $result->getSalary());
    }

    public function testThrowsWhenSalaryExceedsBudget(): void
    {
        $this->expectException(BusinessRuleException::class);
        $this->expectExceptionMessage('límite salarial');

        $club = new Club('club-1', 'Real Madrid', 100.0);
        $player = new Player('player-1', 'Bellingham');

        $this->playerRepository->method('findById')->willReturn($player);
        $this->clubRepository->method('findById')->willReturn($club);

        $this->service->execute('player-1', 'club-1', 200.0);
    }

    public function testThrowsWhenPlayerAlreadyHasClub(): void
    {
        $this->expectException(BusinessRuleException::class);
        $this->expectExceptionMessage('ya pertenece a un club');

        $club = new Club('club-1', 'Real Madrid', 1_000_000.0);
        $player = new Player('player-1', 'Bellingham');
        $player->assignToClub($club, 50_000.0);

        $this->playerRepository->method('findById')->willReturn($player);
        $this->clubRepository->method('findById')->willReturn($club);

        $this->service->execute('player-1', 'club-2', 50_000.0);
    }

    public function testThrowsWhenPlayerNotFound(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->playerRepository->method('findById')->willReturn(null);

        $this->service->execute('nonexistent', 'club-1', 50_000.0);
    }
}
