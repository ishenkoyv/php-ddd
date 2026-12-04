<?php

declare(strict_types=1);

namespace App\Order\Domain\Event\Order;

use App\Common\Domain\Collection\ReadOnlyEntitiesCollection;
use App\Common\Domain\Event\DomainEvent;
use App\Common\Domain\Identity\IdentifierInterface;
use App\Common\Domain\ValueObject\Email;
use App\Common\Domain\ValueObject\StringValue;
use App\Order\Domain\Entity\ShopItem\ShopItem;

final readonly class OrderCreatedEvent extends DomainEvent
{
    public const string NAME = 'order.created';

    /** @param ReadOnlyEntitiesCollection<ShopItem> $items */
    public function __construct(
        IdentifierInterface $aggregateId,
        \DateTimeImmutable $occurredAt,
        public ReadOnlyEntitiesCollection $items,
        public Email $accountEmail,
        public StringValue $deliveryAddress,
        public \DateTimeImmutable $deliveryTime,
    ) {
        parent::__construct($aggregateId, $occurredAt);
    }

    public function eventName(): string
    {
        return self::NAME;
    }
}
