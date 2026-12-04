<?php

declare(strict_types=1);

namespace App\Tests\Order\Domain\Entity\ShopItem;

use App\Common\Domain\Identity\UuidIdentifier;
use App\Common\Domain\ValueObject\Money;
use App\Common\Domain\ValueObject\Quantity;
use App\Common\Domain\ValueObject\StringValue;
use App\Order\Domain\Entity\ShopItem\ShopItem;
use PHPUnit\Framework\TestCase;

final class ShopItemTest extends TestCase
{
    public function test_creates_item_and_calculates_line_total(): void
    {
        $item = new ShopItem(
            UuidIdentifier::fromString('22222222-2222-4222-8222-222222222222'),
            StringValue::fromString('Book', 'Shop item title'),
            StringValue::fromString('A good book', 'Shop item description', 1000, allowEmpty: true),
            Quantity::fromInt(3),
            Money::fromMinorUnits(1250),
        );

        self::assertSame('Book', $item->title->value);
        self::assertSame('A good book', $item->description->value);
        self::assertTrue($item->lineTotal()->equals(Money::fromMinorUnits(3750)));
    }

    public function test_with_quantity_returns_a_new_instance_with_same_identity(): void
    {
        $item = new ShopItem(
            UuidIdentifier::fromString('22222222-2222-4222-8222-222222222222'),
            StringValue::fromString('Book', 'Shop item title'),
            StringValue::fromString('A good book', 'Shop item description', 1000, allowEmpty: true),
            Quantity::fromInt(1),
            Money::fromMinorUnits(1000),
        );

        $updated = $item->withQuantity(Quantity::fromInt(5));

        self::assertSame(1, $item->quantity->value);
        self::assertSame(5, $updated->quantity->value);
        self::assertNotSame($item, $updated);
        self::assertSame($item->id->value(), $updated->id->value());
        self::assertTrue($updated->lineTotal()->equals(Money::fromMinorUnits(5000)));
    }
}
