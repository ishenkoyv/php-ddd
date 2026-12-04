<?php

declare(strict_types=1);

namespace App\Order\Domain\Specification\Order;

use App\Order\Domain\Entity\Order\Order;

final readonly class OrderCanBeSubmittedSpecification extends AbstractOrderSpecification
{
    public function violations(Order $order): array
    {
        $violations = [];

        if (!$order->status->isDraft()) {
            $violations[] = 'Only draft orders can be submitted.';
        }

        if (!$order->hasItems()) {
            $violations[] = 'An order must contain at least one item.';
        }

        if (!$order->isDeliveryTimeInFuture()) {
            $violations[] = 'The delivery time must be in the future.';
        }

        if (!$order->getTotalPrice()->isPositive()) {
            $violations[] = 'The order total must be positive.';
        }

        return $violations;
    }
}
