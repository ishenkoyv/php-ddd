<?php

declare(strict_types=1);

namespace App\Order\Domain\Event\Order;

use App\Common\Domain\Event\DomainEvent;
use App\Common\Domain\Identity\IdentifierInterface;
use App\Common\Domain\ValueObject\StringValue;

final readonly class OrderCanceledEvent extends DomainEvent
{
    public const string NAME = 'order.canceled';

    public function __construct(
        IdentifierInterface $aggregateId,
        \DateTimeImmutable $occurredAt,
        public StringValue $reason,
    ) {
        parent::__construct($aggregateId, $occurredAt);
    }

    public function eventName(): string
    {
        return self::NAME;
    }
}
