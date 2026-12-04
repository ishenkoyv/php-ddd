<?php

declare(strict_types=1);

namespace App\Common\Domain\Collection;

use App\Common\Domain\Exception\InvalidArgumentException;

/**
 * @template T of object
 * @implements \IteratorAggregate<int, T>
 */
class EntitiesCollection implements \Countable, \IteratorAggregate
{
    /** @var array<string, T> */
    private array $items = [];

    /** @var \Closure(T): string */
    private \Closure $identifier;

    /**
     * @param callable(T): string $identifier
     * @param iterable<T> $items
     * @param class-string<T>|null $entityClass
     */
    public function __construct(
        callable $identifier,
        iterable $items = [],
        private ?string $entityClass = null,
    ) {
        $this->identifier = \Closure::fromCallable($identifier);

        foreach ($items as $item) {
            $this->add($item);
        }
    }

    /** @param T $entity */
    public function add(object $entity): void
    {
        if ($this->entityClass !== null && !$entity instanceof $this->entityClass) {
            throw new InvalidArgumentException(sprintf(
                'Entity must be an instance of "%s".',
                $this->entityClass,
            ));
        }

        $identifier = ($this->identifier)($entity);

        if (array_key_exists($identifier, $this->items)) {
            throw new InvalidArgumentException(sprintf(
                'Entity with identifier "%s" already exists.',
                $identifier,
            ));
        }

        $this->items[$identifier] = $entity;
    }

    public function remove(string $identifier): void
    {
        if (!array_key_exists($identifier, $this->items)) {
            throw new InvalidArgumentException(sprintf(
                'Entity with identifier "%s" does not exist.',
                $identifier,
            ));
        }

        unset($this->items[$identifier]);
    }

    public function has(string $identifier): bool
    {
        return array_key_exists($identifier, $this->items);
    }

    /** @return T|null */
    public function get(string $identifier): ?object
    {
        return $this->items[$identifier] ?? null;
    }

    public function isEmpty(): bool
    {
        return $this->items === [];
    }

    public function count(): int
    {
        return count($this->items);
    }

    /** @return self<T> */
    public function copy(): self
    {
        return new self($this->identifier, $this->items, $this->entityClass);
    }

    /** @return \Traversable<int, T> */
    public function getIterator(): \Traversable
    {
        yield from array_values($this->items);
    }

    /** @return list<T> */
    public function toArray(): array
    {
        return array_values($this->items);
    }
}
