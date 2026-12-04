<?php

declare(strict_types=1);

namespace App\Order\Domain\Event\Order;

use App\Common\Domain\Event\DomainEvent;
use App\Common\Domain\Identity\IdentifierInterface;
use App\Common\Domain\ValueObject\Email;
use App\Common\Domain\ValueObject\StringValue;

final readonly class OrderDetailsChangedEvent extends DomainEvent
{
    public const string NAME = 'order.details_changed';

    public function __construct(
        IdentifierInterface $aggregateId,
        \DateTimeImmutable $occurredAt,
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
