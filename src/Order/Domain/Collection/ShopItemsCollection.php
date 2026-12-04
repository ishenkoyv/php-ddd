<?php

declare(strict_types=1);

namespace App\Order\Domain\Collection;

use App\Common\Domain\Collection\EntitiesCollection;
use App\Order\Domain\Entity\ShopItem\ShopItem;

/**
 * @extends EntitiesCollection<ShopItem>
 */
final class ShopItemsCollection extends EntitiesCollection
{
    /** @param iterable<ShopItem> $items */
    public function __construct(iterable $items = [])
    {
        parent::__construct(
            static fn (ShopItem $item): string => $item->id->value(),
            $items,
            ShopItem::class,
        );
    }

    public function copy(): self
    {
        return new self($this->toArray());
    }
}
