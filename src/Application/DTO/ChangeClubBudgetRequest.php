<?php

declare(strict_types=1);

namespace App\Application\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class ChangeClubBudgetRequest
{
    public function __construct(
        #[Assert\NotNull(message: 'El presupuesto es obligatorio.')]
        #[Assert\Positive(message: 'El presupuesto debe ser un valor positivo.')]
        public readonly float $budget = 0.0,
    ) {
    }
}
