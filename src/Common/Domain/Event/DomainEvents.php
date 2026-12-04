<?php

declare(strict_types=1);

namespace App\Common\Domain\Event;

/** @implements \IteratorAggregate<int, DomainEventInterface> */
final readonly class DomainEvents implements \Countable, \IteratorAggregate
{
    /** @param list<DomainEventInterface> $events */
    private function __construct(private array $events)
    {
    }

    public static function empty(): self
    {
        return new self([]);
    }

    /** @param list<DomainEventInterface> $events */
    public static function fromList(array $events): self
    {
        return new self($events);
    }

    public function with(DomainEventInterface $event): self
    {
        return new self([...$this->events, $event]);
    }

    public function isEmpty(): bool
    {
        return $this->events === [];
    }

    public function count(): int
    {
        return count($this->events);
    }

    /** @return \Traversable<int, DomainEventInterface> */
    public function getIterator(): \Traversable
    {
        yield from $this->events;
    }

    /** @return list<DomainEventInterface> */
    public function toArray(): array
    {
        return $this->events;
    }
}
