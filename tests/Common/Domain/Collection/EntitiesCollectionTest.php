<?php

declare(strict_types=1);

namespace App\Tests\Common\Domain\Collection;

use App\Common\Domain\Collection\EntitiesCollection;
use App\Common\Domain\Exception\InvalidArgumentException;
use App\Tests\Common\Domain\Collection\Fixture\TestEntity;
use PHPUnit\Framework\TestCase;

final class EntitiesCollectionTest extends TestCase
{
    public function test_starts_empty(): void
    {
        $collection = $this->collection();

        self::assertTrue($collection->isEmpty());
        self::assertCount(0, $collection);
        self::assertSame([], $collection->toArray());
    }

    public function test_adds_and_finds_entities(): void
    {
        $entity = new TestEntity('one');
        $collection = $this->collection();

        $collection->add($entity);

        self::assertFalse($collection->isEmpty());
        self::assertCount(1, $collection);
        self::assertTrue($collection->has('one'));
        self::assertSame($entity, $collection->get('one'));
        self::assertSame([$entity], $collection->toArray());
    }

    public function test_rejects_duplicate_identifiers(): void
    {
        $collection = $this->collection();
        $collection->add(new TestEntity('one'));

        $this->expectException(InvalidArgumentException::class);

        $collection->add(new TestEntity('one'));
    }

    public function test_removes_entities(): void
    {
        $collection = $this->collection();
        $collection->add(new TestEntity('one'));
        $collection->add(new TestEntity('two'));

        $collection->remove('one');

        self::assertFalse($collection->has('one'));
        self::assertTrue($collection->has('two'));
        self::assertCount(1, $collection);
    }

    public function test_rejects_removing_unknown_identifier(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->collection()->remove('missing');
    }

    public function test_copy_is_independent(): void
    {
        $collection = $this->collection();
        $collection->add(new TestEntity('one'));
        $copy = $collection->copy();

        $collection->add(new TestEntity('two'));

        self::assertCount(2, $collection);
        self::assertCount(1, $copy);
    }

    public function test_iterates_entities(): void
    {
        $first = new TestEntity('one');
        $second = new TestEntity('two');
        $collection = $this->collection();
        $collection->add($first);
        $collection->add($second);

        self::assertSame([$first, $second], iterator_to_array($collection));
    }

    /** @return EntitiesCollection<TestEntity> */
    private function collection(): EntitiesCollection
    {
        return new EntitiesCollection(static fn (TestEntity $entity): string => $entity->id);
    }
}
