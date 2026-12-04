<?php

declare(strict_types=1);

namespace App\Order\Domain\Policy\Order;

use App\Order\Domain\Entity\Order\Order;
use App\Order\Domain\Specification\Order\OrderCanBeCanceledSpecification;

final readonly class OrderCancellationPolicy implements OrderCancellationPolicyInterface
{
    public function evaluate(Order $order): PolicyDecision
    {
        $violations = (new OrderCanBeCanceledSpecification())->violations($order);

        return $violations === []
            ? PolicyDecision::allow()
            : PolicyDecision::deny(...$violations);
    }
}
