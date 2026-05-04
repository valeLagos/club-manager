<?php

declare(strict_types=1);

namespace App\Domain\Exception;

class BusinessRuleException extends \DomainException
{
    /** @param array<string, mixed> $details */
    public function __construct(
        string $message,
        private readonly array $details = [],
        int $code = 0,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $code, $previous);
    }

    /** @return array<string, mixed> */
    public function getDetails(): array
    {
        return $this->details;
    }
}
