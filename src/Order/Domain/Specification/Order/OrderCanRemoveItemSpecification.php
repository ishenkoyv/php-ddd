<?php

declare(strict_types=1);

namespace App\Order\Domain\Specification\Order;

use App\Order\Domain\Entity\Order\Order;

final readonly class OrderCanRemoveItemSpecification extends AbstractOrderSpecification
{
    public function violations(Order $order): array
    {
        $violations = [];

        if (!$order->status->isDraft()) {
            $violations[] = 'Items can only be removed from draft orders.';
        }

        if ($order->getItemCount() <= 1) {
            $violations[] = 'An order must contain at least one item.';
        }

        return $violations;
    }
}
