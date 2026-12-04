<?php

declare(strict_types=1);

namespace App\Order\Domain\Port\Api\Order\Factory;

use App\Order\Domain\Entity\Order\OrderSnapshot;
use App\Order\Domain\Port\Api\Order\Entity\OrderInterface;

interface OrderRehydratorInterface
{
    public function rehydrate(OrderSnapshot $snapshot): OrderInterface;
}
