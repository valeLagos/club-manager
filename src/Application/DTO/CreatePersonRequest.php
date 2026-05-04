<?php

declare(strict_types=1);

namespace App\Application\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class CreatePersonRequest
{
    public function __construct(
        #[Assert\NotBlank(message: 'El nombre es obligatorio.')]
        #[Assert\Length(max: 255)]
        public readonly string $name = '',
    ) {
    }
}
