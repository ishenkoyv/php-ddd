<?php

declare(strict_types=1);

namespace App\Order\Domain\Event\Order;

use App\Common\Domain\Event\DomainEvent;
use App\Common\Domain\Identity\IdentifierInterface;
use App\Common\Domain\ValueObject\Money;

final readonly class OrderPaidEvent extends DomainEvent
{
    public const string NAME = 'order.paid';

    public function __construct(
        IdentifierInterface $aggregateId,
        \DateTimeImmutable $occurredAt,
        public IdentifierInterface $paymentId,
        public Money $amount,
    ) {
        parent::__construct($aggregateId, $occurredAt);
    }

    public function eventName(): string
    {
        return self::NAME;
    }
}
