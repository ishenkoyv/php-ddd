<?php

declare(strict_types=1);

namespace App\Order\Domain\Specification\Order;

use App\Order\Domain\Entity\Order\Order;

final readonly class OrderCanBePaidSpecification extends AbstractOrderSpecification
{
    public function violations(Order $order): array
    {
        $violations = [];

        if (!$order->status->isAwaitingPayment()) {
            $violations[] = 'Only submitted orders can be paid.';
        }

        if (!$order->getTotalPrice()->isPositive()) {
            $violations[] = 'The order total must be positive.';
        }

        return $violations;
    }
}
