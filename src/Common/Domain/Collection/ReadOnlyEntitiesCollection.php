<?php

declare(strict_types=1);

namespace App\Common\Domain\Collection;

/**
 * @template T of object
 * @implements \IteratorAggregate<int, T>
 */
final readonly class ReadOnlyEntitiesCollection implements \Countable, \IteratorAggregate
{
    /** @var EntitiesCollection<T> */
    private EntitiesCollection $items;

    /** @param EntitiesCollection<T> $items */
    public function __construct(EntitiesCollection $items)
    {
        $this->items = $items->copy();
    }

    public function has(string $identifier): bool
    {
        return $this->items->has($identifier);
    }

    /** @return T|null */
    public function get(string $identifier): ?object
    {
        return $this->items->get($identifier);
    }

    public function isEmpty(): bool
    {
        return $this->items->isEmpty();
    }

    public function count(): int
    {
        return $this->items->count();
    }

    /** @return \Traversable<int, T> */
    public function getIterator(): \Traversable
    {
        yield from $this->items;
    }

    /** @return list<T> */
    public function toArray(): array
    {
        return $this->items->toArray();
    }
}
