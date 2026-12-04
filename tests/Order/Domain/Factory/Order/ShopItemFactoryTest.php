<?php

declare(strict_types=1);

namespace App\Tests\Order\Domain\Factory\Order;

use App\Common\Domain\ValueObject\Money;
use App\Common\Domain\ValueObject\Quantity;
use App\Order\Domain\Factory\Order\ShopItemFactory;
use App\Tests\Order\Domain\Support\Order\SequenceIdGenerator;
use PHPUnit\Framework\TestCase;

final class ShopItemFactoryTest extends TestCase
{
    public function test_creates_item_with_generated_id(): void
    {
        $factory = new ShopItemFactory(new SequenceIdGenerator());

        $item = $factory->create('Book', 'A good book', Quantity::fromInt(2), Money::fromMinorUnits(1000));

        self::assertSame('00000000-0000-4000-8000-000000000001', $item->id->value());
        self::assertSame('Book', $item->title->value);
        self::assertSame(2, $item->quantity->value);
        self::assertTrue($item->lineTotal()->equals(Money::fromMinorUnits(2000)));
    }

    public function test_generates_different_ids(): void
    {
        $factory = new ShopItemFactory(new SequenceIdGenerator());

        $first = $factory->create('Book', '', Quantity::fromInt(1), Money::fromMinorUnits(100));
        $second = $factory->create('Pen', '', Quantity::fromInt(1), Money::fromMinorUnits(100));

        self::assertNotSame($first->id->value(), $second->id->value());
    }
}
