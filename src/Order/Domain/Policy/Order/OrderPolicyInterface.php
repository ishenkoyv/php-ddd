<?php

declare(strict_types=1);

namespace App\Order\Domain\Policy\Order;

use App\Common\Domain\Policy\PolicyInterface;
use App\Order\Domain\Entity\Order\Order;

interface OrderPolicyInterface extends PolicyInterface
{
    public function evaluate(Order $order): PolicyDecision;
}
