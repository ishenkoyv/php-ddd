<?php

declare(strict_types=1);

namespace App\Order\Domain\Event\Order;

use App\Common\Domain\Collection\ReadOnlyEntitiesCollection;
use App\Common\Domain\Event\DomainEvent;
use App\Common\Domain\Identity\IdentifierInterface;
use App\Order\Domain\Entity\ShopItem\ShopItem;

final readonly class OrderItemsUpdatedEvent extends DomainEvent
{
    public const string NAME = 'order.items_updated';

    /** @param ReadOnlyEntitiesCollection<ShopItem> $items */
    public function __construct(
        IdentifierInterface $aggregateId,
        \DateTimeImmutable $occurredAt,
        public ReadOnlyEntitiesCollection $items,
    ) {
        parent::__construct($aggregateId, $occurredAt);
    }

    public function eventName(): string
    {
        return self::NAME;
    }
}
