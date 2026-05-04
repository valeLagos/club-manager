<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'players')]
class Player
{
    #[ORM\Id]
    #[ORM\Column(type: 'string', length: 36)]
    private string $id;

    #[ORM\Column(type: 'string', length: 255)]
    private string $name;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $salary = null;

    #[ORM\ManyToOne(targetEntity: Club::class, inversedBy: 'players')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?Club $club = null;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $updatedAt;

    public function __construct(string $id, string $name)
    {
        $this->id = $id;
        $this->name = $name;
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getSalary(): ?float
    {
        return $this->salary;
    }

    public function getClub(): ?Club
    {
        return $this->club;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function assignToClub(Club $club, float $salary): void
    {
        $this->club = $club;
        $this->salary = $salary;
        $this->updatedAt = new \DateTimeImmutable();
        // Gestión de la relación bidireccional en memoria
        if (!$club->getPlayers()->contains($this)) {
            $club->getPlayers()->add($this);
        }
    }

    public function removeFromClub(): void
    {
        if (null !== $this->club) {
            $this->club->getPlayers()->removeElement($this);
        }
        $this->club = null;
        $this->salary = null;
        $this->updatedAt = new \DateTimeImmutable();
    }
}
