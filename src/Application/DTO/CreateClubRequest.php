<?php

declare(strict_types=1);

namespace App\Application\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class CreateClubRequest
{
    public function __construct(
        #[Assert\NotBlank(message: 'El nombre del club es obligatorio.')]
        #[Assert\Length(max: 255)]
        public readonly string $name = '',

        #[Assert\NotNull(message: 'El presupuesto es obligatorio.')]
        #[Assert\Positive(message: 'El presupuesto debe ser un valor positivo.')]
        public readonly float $budget = 0.0,
    ) {
    }
}
