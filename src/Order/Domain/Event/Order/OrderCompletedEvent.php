<?php

declare(strict_types=1);

namespace App\Order\Domain\Event\Order;

use App\Common\Domain\Event\DomainEvent;
use App\Common\Domain\Identity\IdentifierInterface;

final readonly class OrderCompletedEvent extends DomainEvent
{
    public const string NAME = 'order.completed';

    public function __construct(
        IdentifierInterface $aggregateId,
        \DateTimeImmutable $occurredAt,
    ) {
        parent::__construct($aggregateId, $occurredAt);
    }

    public function eventName(): string
    {
        return self::NAME;
    }
}
