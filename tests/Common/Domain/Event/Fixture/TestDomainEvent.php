<?php

declare(strict_types=1);

namespace App\Tests\Common\Domain\Event\Fixture;

use App\Common\Domain\Event\DomainEvent;
use App\Common\Domain\Identity\IdentifierInterface;

final readonly class TestDomainEvent extends DomainEvent
{
    public function __construct(IdentifierInterface $aggregateId, \DateTimeImmutable $occurredAt)
    {
        parent::__construct($aggregateId, $occurredAt);
    }

    public function eventName(): string
    {
        return 'test.event';
    }
}
