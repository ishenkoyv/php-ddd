<?php

declare(strict_types=1);

namespace App\Tests\Order\Domain\Collection;

use App\Common\Domain\Exception\InvalidArgumentException;
use App\Order\Domain\Collection\ShopItemsCollection;
use App\Tests\Order\Domain\Support\Order\Mother\OrderMother;
use PHPUnit\Framework\TestCase;

final class ShopItemsCollectionTest extends TestCase
{
    public function test_accepts_shop_items(): void
    {
        $collection = new ShopItemsCollection([
            OrderMother::item(OrderMother::ITEM_ID),
            OrderMother::item(OrderMother::SECOND_ITEM_ID),
        ]);

        self::assertCount(2, $collection);
    }

    public function test_rejects_non_shop_items(): void
    {
        $this->expectException(InvalidArgumentException::class);

        /** @phpstan-ignore-next-line intentionally invalid collection element */
        new ShopItemsCollection([new \stdClass()]);
    }

    public function test_rejects_duplicate_identifiers(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new ShopItemsCollection([
            OrderMother::item(OrderMother::ITEM_ID),
            OrderMother::item(OrderMother::ITEM_ID),
        ]);
    }
}
