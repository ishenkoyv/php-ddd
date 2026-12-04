<?php

declare(strict_types=1);

namespace App\Order\Domain\Policy\Order;

use App\Order\Domain\Entity\Order\Order;
use App\Order\Domain\Specification\Order\OrderCanBeCompletedSpecification;

final readonly class OrderCompletionPolicy implements OrderCompletionPolicyInterface
{
    public function evaluate(Order $order): PolicyDecision
    {
        $violations = (new OrderCanBeCompletedSpecification())->violations($order);

        return $violations === []
            ? PolicyDecision::allow()
            : PolicyDecision::deny(...$violations);
    }
}
