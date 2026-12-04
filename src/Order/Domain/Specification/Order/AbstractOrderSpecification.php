<?php

declare(strict_types=1);

namespace App\Order\Domain\Specification\Order;

use App\Common\Domain\Exception\SpecificationException;
use App\Common\Domain\Specification\SpecificationInterface;
use App\Order\Domain\Entity\Order\Order;

abstract readonly class AbstractOrderSpecification implements SpecificationInterface
{
    public function isSatisfiedBy(mixed $candidate): bool
    {
        return $candidate instanceof Order && $this->violations($candidate) === [];
    }

    /** @return list<string> */
    abstract public function violations(Order $order): array;

    public function assertSatisfiedBy(Order $order): void
    {
        $violations = $this->violations($order);

        if ($violations !== []) {
            throw new SpecificationException($violations);
        }
    }
}
