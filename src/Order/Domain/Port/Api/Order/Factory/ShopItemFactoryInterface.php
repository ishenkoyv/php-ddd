<?php

declare(strict_types=1);

namespace App\Order\Domain\Port\Api\Order\Factory;

use App\Common\Domain\Factory\FactoryInterface;
use App\Common\Domain\ValueObject\Money;
use App\Common\Domain\ValueObject\Quantity;
use App\Order\Domain\Port\Api\Order\Entity\ShopItemInterface;

interface ShopItemFactoryInterface extends FactoryInterface
{
    public function create(
        string $title,
        string $description,
        Quantity $quantity,
        Money $unitPrice,
    ): ShopItemInterface;
}
