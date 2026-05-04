<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Domain\Entity\Club;
use App\Domain\Entity\Coach;
use App\Domain\Entity\Player;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\Uid\Uuid;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // --- Clubes ---
        $realMadrid = new Club(Uuid::v4()->toRfc4122(), 'Real Madrid CF', 500_000_000.0);
        $barcelona = new Club(Uuid::v4()->toRfc4122(), 'FC Barcelona', 450_000_000.0);
        $atletico = new Club(Uuid::v4()->toRfc4122(), 'Atlético de Madrid', 200_000_000.0);

        $manager->persist($realMadrid);
        $manager->persist($barcelona);
        $manager->persist($atletico);

        // --- Jugadores libres ---
        $freePlayer1 = new Player(Uuid::v4()->toRfc4122(), 'Carlos López');
        $freePlayer2 = new Player(Uuid::v4()->toRfc4122(), 'Martín García');
        $manager->persist($freePlayer1);
        $manager->persist($freePlayer2);

        // --- Jugadores asignados ---
        $player1 = new Player(Uuid::v4()->toRfc4122(), 'Jude Bellingham');
        $player1->assignToClub($realMadrid, 15_000_000.0);
        $manager->persist($player1);

        $player2 = new Player(Uuid::v4()->toRfc4122(), 'Vinícius Jr');
        $player2->assignToClub($realMadrid, 18_000_000.0);
        $manager->persist($player2);

        $player3 = new Player(Uuid::v4()->toRfc4122(), 'Pedri González');
        $player3->assignToClub($barcelona, 12_000_000.0);
        $manager->persist($player3);

        // --- Entrenadores libres ---
        $freeCoach = new Coach(Uuid::v4()->toRfc4122(), 'Roberto Moreno');
        $manager->persist($freeCoach);

        // --- Entrenadores asignados ---
        $coach1 = new Coach(Uuid::v4()->toRfc4122(), 'Carlo Ancelotti');
        $coach1->assignToClub($realMadrid, 10_000_000.0);
        $manager->persist($coach1);

        $coach2 = new Coach(Uuid::v4()->toRfc4122(), 'Hansi Flick');
        $coach2->assignToClub($barcelona, 8_000_000.0);
        $manager->persist($coach2);

        $manager->flush();
    }
}
