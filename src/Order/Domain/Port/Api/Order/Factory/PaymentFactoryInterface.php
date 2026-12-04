<?php

declare(strict_types=1);

namespace App\Order\Domain\Port\Api\Order\Factory;

use App\Common\Domain\Factory\FactoryInterface;
use App\Common\Domain\ValueObject\Money;
use App\Order\Domain\Port\Api\Order\Entity\PaymentInterface;

interface PaymentFactoryInterface extends FactoryInterface
{
    public function create(Money $amount): PaymentInterface;
}
