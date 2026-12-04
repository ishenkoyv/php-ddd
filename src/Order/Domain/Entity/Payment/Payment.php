<?php

declare(strict_types=1);

namespace App\Order\Domain\Entity\Payment;

use App\Common\Domain\Exception\InvalidArgumentException;
use App\Common\Domain\Identity\IdentifierInterface;
use App\Common\Domain\ValueObject\Money;
use App\Order\Domain\Port\Api\Order\Entity\PaymentInterface;

final class Payment implements PaymentInterface
{
    public function __construct(
        public private(set) IdentifierInterface $id,
        public private(set) Money $amount,
        public private(set) \DateTimeImmutable $paidAt,
    ) {
        if (!$amount->isPositive()) {
            throw new InvalidArgumentException('Payment amount must be positive.');
        }
    }

}
