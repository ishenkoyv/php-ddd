<?php

declare(strict_types=1);

namespace App\Order\Domain\Port\Api\Order\Factory;

use App\Common\Domain\Factory\FactoryInterface;
use App\Common\Domain\ValueObject\Email;
use App\Common\Domain\ValueObject\StringValue;
use App\Order\Domain\Collection\ShopItemsCollection;
use App\Order\Domain\Port\Api\Order\Entity\OrderInterface;

interface OrderFactoryInterface extends FactoryInterface
{
    public function create(
        Email $accountEmail,
        StringValue $deliveryAddress,
        \DateTimeImmutable $deliveryTime,
        ShopItemsCollection $items,
    ): OrderInterface;
}
