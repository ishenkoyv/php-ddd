<?php

declare(strict_types=1);

namespace App\Order\Domain\Port\Api\Order\Entity;

use App\Common\Domain\Identity\IdentifierInterface;
use App\Common\Domain\ValueObject\Money;
use App\Common\Domain\ValueObject\Quantity;
use App\Common\Domain\ValueObject\StringValue;

interface ShopItemInterface
{
    public IdentifierInterface $id { get; }

    public StringValue $title { get; }

    public StringValue $description { get; }

    public Quantity $quantity { get; }

    public Money $unitPrice { get; }

    public function lineTotal(): Money;
}
