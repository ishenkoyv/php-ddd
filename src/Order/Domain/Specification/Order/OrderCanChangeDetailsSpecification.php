<?php

declare(strict_types=1);

namespace App\Order\Domain\Specification\Order;

use App\Order\Domain\Entity\Order\Order;

final readonly class OrderCanChangeDetailsSpecification extends AbstractOrderSpecification
{
    public function violations(Order $order): array
    {
        if (!$order->status->isDraft()) {
            return ['Order details can only be changed in draft status.'];
        }

        return [];
    }
}
