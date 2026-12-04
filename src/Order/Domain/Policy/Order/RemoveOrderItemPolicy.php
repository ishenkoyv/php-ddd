<?php

declare(strict_types=1);

namespace App\Order\Domain\Policy\Order;

use App\Order\Domain\Entity\Order\Order;
use App\Order\Domain\Specification\Order\OrderCanRemoveItemSpecification;

final readonly class RemoveOrderItemPolicy implements RemoveOrderItemPolicyInterface
{
    public function evaluate(Order $order): PolicyDecision
    {
        $violations = (new OrderCanRemoveItemSpecification())->violations($order);

        return $violations === []
            ? PolicyDecision::allow()
            : PolicyDecision::deny(...$violations);
    }
}
