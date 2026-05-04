<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'clubs')]
#[ORM\HasLifecycleCallbacks]
class Club
{
    #[ORM\Id]
    #[ORM\Column(type: 'string', length: 36)]
    private string $id;

    #[ORM\Column(type: 'string', length: 255)]
    private string $name;

    #[ORM\Column(type: 'float')]
    private float $budget;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $updatedAt;

    #[ORM\OneToMany(targetEntity: Player::class, mappedBy: 'club')]
    private Collection $players;

    #[ORM\OneToMany(targetEntity: Coach::class, mappedBy: 'club')]
    private Collection $coaches;

    public function __construct(string $id, string $name, float $budget)
    {
        $this->id = $id;
        $this->name = $name;
        $this->budget = $budget;
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
        $this->players = new ArrayCollection();
        $this->coaches = new ArrayCollection();
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getBudget(): float
    {
        return $this->budget;
    }

    public function setBudget(float $budget): void
    {
        $this->budget = $budget;
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }

    /** @return Collection<int, Player> */
    public function getPlayers(): Collection
    {
        return $this->players;
    }

    /** @return Collection<int, Coach> */
    public function getCoaches(): Collection
    {
        return $this->coaches;
    }

    public function getTotalSalaries(): float
    {
        $playerSalaries = $this->players->filter(fn (Player $p) => null !== $p->getSalary())
            ->reduce(fn (float $carry, Player $p) => $carry + $p->getSalary(), 0.0);

        $coachSalaries = $this->coaches->filter(fn (Coach $c) => null !== $c->getSalary())
            ->reduce(fn (float $carry, Coach $c) => $carry + $c->getSalary(), 0.0);

        return $playerSalaries + $coachSalaries;
    }

    #[ORM\PreUpdate]
    public function onPreUpdate(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }
}
