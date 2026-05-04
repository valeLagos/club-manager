<?php

declare(strict_types=1);

namespace App\Application\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class AssignToClubRequest
{
    public function __construct(
        #[Assert\NotBlank(message: 'El club_id es obligatorio.')]
        public readonly string $clubId = '',

        #[Assert\NotNull(message: 'El salario es obligatorio.')]
        #[Assert\Positive(message: 'El salario debe ser un valor positivo.')]
        public readonly float $salary = 0.0,
    ) {
    }
}
