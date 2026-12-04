<?php

declare(strict_types=1);

namespace App\Tests\Common\Domain\Event;

use App\Common\Domain\Event\DomainEvents;
use App\Tests\Common\Domain\Event\Fixture\TestDomainEvent;
use App\Tests\Common\Domain\Event\Fixture\TestIdentifier;
use PHPUnit\Framework\TestCase;

final class DomainEventsTest extends TestCase
{
    public function test_empty_collection(): void
    {
        $events = DomainEvents::empty();

        self::assertTrue($events->isEmpty());
        self::assertCount(0, $events);
        self::assertSame([], $events->toArray());
    }

    public function test_with_returns_a_new_collection(): void
    {
        $event = new TestDomainEvent(
            new TestIdentifier('aggregate-1'),
            new \DateTimeImmutable('2026-01-01 10:00:00', new \DateTimeZone('UTC')),
        );

        $events = DomainEvents::empty();
        $updated = $events->with($event);

        self::assertTrue($events->isEmpty());
        self::assertCount(1, $updated);
        self::assertSame([$event], $updated->toArray());
        self::assertSame([$event], iterator_to_array($updated));
    }
}
