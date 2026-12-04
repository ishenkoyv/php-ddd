<?php

declare(strict_types=1);

namespace App\Order\Domain\Policy\Order\CancellationPolicy;

use App\Order\Domain\Entity\Order\Order;
use App\Order\Domain\Policy\Order\OrderCancellationPolicyInterface;
use App\Order\Domain\Policy\Order\PolicyDecision;
use App\Order\Domain\Specification\Order\OrderCanBeCanceledSpecification;
use App\Order\Domain\ValueObject\Order\OrderStatus;

final readonly class CancelWithBonusesCompensation implements OrderCancellationPolicyInterface
{
    public function evaluate(Order $order): PolicyDecision
    {
        $violations = (new OrderCanBeCanceledSpecification([OrderStatus::Submitted]))->violations($order);

        return $violations === []
            ? PolicyDecision::allow()
            : PolicyDecision::deny(...$violations);
    }
}
