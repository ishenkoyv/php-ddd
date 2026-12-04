<?php

declare(strict_types=1);

namespace App\Order\Domain\Port\Api\Order\Entity;

use App\Common\Domain\Identity\IdentifierInterface;
use App\Common\Domain\ValueObject\Money;

interface PaymentInterface
{
    public IdentifierInterface $id { get; }

    public Money $amount { get; }

    public \DateTimeImmutable $paidAt { get; }
}
