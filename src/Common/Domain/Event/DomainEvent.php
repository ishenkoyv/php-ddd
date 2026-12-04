<?php

declare(strict_types=1);

namespace App\Common\Domain\Event;

use App\Common\Domain\Identity\IdentifierInterface;

abstract readonly class DomainEvent implements DomainEventInterface
{
    public function __construct(
        private IdentifierInterface $aggregateId,
        private \DateTimeImmutable $occurredAt,
    ) {
    }

    final public function aggregateId(): IdentifierInterface
    {
        return $this->aggregateId;
    }

    final public function occurredAt(): \DateTimeImmutable
    {
        return $this->occurredAt;
    }
}
