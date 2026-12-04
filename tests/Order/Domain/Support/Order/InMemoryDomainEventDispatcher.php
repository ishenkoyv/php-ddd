<?php

declare(strict_types=1);

namespace App\Tests\Order\Domain\Support\Order;

use App\Common\Domain\Event\DomainEventInterface;
use App\Order\Domain\Port\Spi\Order\DomainEventDispatcherInterface;

final class InMemoryDomainEventDispatcher implements DomainEventDispatcherInterface
{
    /** @var list<DomainEventInterface> */
    private array $events = [];

    public function dispatch(DomainEventInterface ...$events): void
    {
        foreach ($events as $event) {
            $this->events[] = $event;
        }
    }

    /** @return list<DomainEventInterface> */
    public function events(): array
    {
        return $this->events;
    }

    public function clear(): void
    {
        $this->events = [];
    }
}
