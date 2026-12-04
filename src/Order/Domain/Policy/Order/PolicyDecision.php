<?php

declare(strict_types=1);

namespace App\Order\Domain\Policy\Order;

use App\Common\Domain\Exception\InvalidArgumentException;

final readonly class PolicyDecision
{
    /** @param list<string> $violations */
    private function __construct(
        private bool $allowed,
        private array $violations,
    ) {
    }

    public static function allow(): self
    {
        return new self(true, []);
    }

    public static function deny(string ...$violations): self
    {
        if ($violations === []) {
            throw new InvalidArgumentException('A denied policy decision requires at least one violation.');
        }

        return new self(false, array_values($violations));
    }

    public function isAllowed(): bool
    {
        return $this->allowed;
    }

    /** @return list<string> */
    public function violations(): array
    {
        return $this->violations;
    }
}
