<?php

declare(strict_types=1);

namespace App\Order\Domain\Policy\Order;

use App\Order\Domain\Entity\Order\Order;
use App\Order\Domain\Specification\Order\OrderCanBeSubmittedSpecification;

final readonly class OrderSubmissionPolicy implements OrderSubmissionPolicyInterface
{
    public function evaluate(Order $order): PolicyDecision
    {
        $violations = (new OrderCanBeSubmittedSpecification())->violations($order);

        return $violations === []
            ? PolicyDecision::allow()
            : PolicyDecision::deny(...$violations);
    }
}
