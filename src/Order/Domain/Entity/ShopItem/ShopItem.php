<?php

declare(strict_types=1);

namespace App\Order\Domain\Entity\ShopItem;

use App\Common\Domain\Identity\IdentifierInterface;
use App\Common\Domain\ValueObject\Money;
use App\Common\Domain\ValueObject\Quantity;
use App\Common\Domain\ValueObject\StringValue;
use App\Order\Domain\Port\Api\Order\Entity\ShopItemInterface;

final class ShopItem implements ShopItemInterface
{
    public function __construct(
        public private(set) IdentifierInterface $id,
        public private(set) StringValue $title,
        public private(set) StringValue $description,
        public private(set) Quantity $quantity,
        public private(set) Money $unitPrice,
    ) {
    }

    public function lineTotal(): Money
    {
        return $this->unitPrice->multiply($this->quantity);
    }

    public function withQuantity(Quantity $quantity): self
    {
        return new self(
            $this->id,
            $this->title,
            $this->description,
            $quantity,
            $this->unitPrice,
        );
    }

}
