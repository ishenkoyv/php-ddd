<?php

declare(strict_types=1);

namespace App\Order\Domain\Factory\Order;

use App\Common\Domain\Identity\UuidIdentifier;
use App\Common\Domain\ValueObject\Email;
use App\Common\Domain\ValueObject\StringValue;
use App\Order\Domain\Collection\ShopItemsCollection;
use App\Order\Domain\Entity\Order\Order;
use App\Order\Domain\Port\Api\Order\Factory\OrderFactoryInterface;
use App\Order\Domain\Port\Spi\Order\IdGeneratorInterface;

final readonly class OrderFactory implements OrderFactoryInterface
{
    public function __construct(private IdGeneratorInterface $idGenerator)
    {
    }

    public function create(
        Email $accountEmail,
        StringValue $deliveryAddress,
        \DateTimeImmutable $deliveryTime,
        ShopItemsCollection $items,
    ): Order {
        $id = UuidIdentifier::fromString($this->idGenerator->generate());

        return new Order(
            $id,
            $accountEmail,
            $deliveryAddress,
            $deliveryTime,
            $items,
        );
    }
}
