<?php

declare(strict_types=1);

namespace App\Order\Domain\Factory\Order;

use App\Common\Domain\Identity\UuidIdentifier;
use App\Common\Domain\ValueObject\Money;
use App\Common\Domain\ValueObject\Quantity;
use App\Common\Domain\ValueObject\StringValue;
use App\Order\Domain\Entity\ShopItem\ShopItem;
use App\Order\Domain\Port\Api\Order\Factory\ShopItemFactoryInterface;
use App\Order\Domain\Port\Spi\Order\IdGeneratorInterface;

final readonly class ShopItemFactory implements ShopItemFactoryInterface
{
    public function __construct(private IdGeneratorInterface $idGenerator)
    {
    }

    public function create(
        string $title,
        string $description,
        Quantity $quantity,
        Money $unitPrice,
    ): ShopItem {
        return new ShopItem(
            UuidIdentifier::fromString($this->idGenerator->generate()),
            StringValue::fromString($title, 'Shop item title', 255),
            StringValue::fromString($description, 'Shop item description', 1000, allowEmpty: true),
            $quantity,
            $unitPrice,
        );
    }
}
