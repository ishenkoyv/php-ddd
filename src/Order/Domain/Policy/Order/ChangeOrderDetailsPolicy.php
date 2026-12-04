<?php

declare(strict_types=1);

namespace App\Order\Domain\Policy\Order;

use App\Order\Domain\Entity\Order\Order;
use App\Order\Domain\Specification\Order\OrderCanChangeDetailsSpecification;

final readonly class ChangeOrderDetailsPolicy implements ChangeOrderDetailsPolicyInterface
{
    public function evaluate(Order $order): PolicyDecision
    {
        $violations = (new OrderCanChangeDetailsSpecification())->violations($order);

        return $violations === []
            ? PolicyDecision::allow()
            : PolicyDecision::deny(...$violations);
    }
}
