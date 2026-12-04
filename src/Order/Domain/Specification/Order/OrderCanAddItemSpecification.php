<?php

declare(strict_types=1);

namespace App\Order\Domain\Specification\Order;

use App\Order\Domain\Entity\Order\Order;

final readonly class OrderCanAddItemSpecification extends AbstractOrderSpecification
{
    public function violations(Order $order): array
    {
        if (!$order->status->isDraft()) {
            return ['Items can only be added to draft orders.'];
        }

        return [];
    }
}
