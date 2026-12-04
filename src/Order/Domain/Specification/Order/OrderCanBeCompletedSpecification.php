<?php

declare(strict_types=1);

namespace App\Order\Domain\Specification\Order;

use App\Order\Domain\Entity\Order\Order;

final readonly class OrderCanBeCompletedSpecification extends AbstractOrderSpecification
{
    public function violations(Order $order): array
    {
        $violations = [];

        if (!$order->status->isPaid()) {
            $violations[] = 'Only paid orders can be completed.';
        }

        if (!$order->hasDeliveryTimeArrived()) {
            $violations[] = 'The delivery time has not arrived yet.';
        }

        return $violations;
    }
}
