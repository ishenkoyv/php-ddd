<?php

declare(strict_types=1);

namespace App\Tests\Order\Domain\Entity\Payment;

use App\Common\Domain\Exception\InvalidArgumentException;
use App\Common\Domain\Identity\UuidIdentifier;
use App\Common\Domain\ValueObject\Money;
use App\Order\Domain\Entity\Payment\Payment;
use App\Tests\Order\Domain\Support\Order\Mother\OrderMother;
use PHPUnit\Framework\TestCase;

final class PaymentTest extends TestCase
{
    public function test_creates_payment(): void
    {
        $paymentId = UuidIdentifier::fromString(OrderMother::PAYMENT_ID);
        $now = OrderMother::now();

        $payment = new Payment(
            $paymentId,
            Money::fromMinorUnits(2000),
            $now,
        );

        self::assertSame($paymentId->value(), $payment->id->value());
        self::assertTrue($payment->amount->equals(Money::fromMinorUnits(2000)));
        self::assertSame($now, $payment->paidAt);
    }

    public function test_rejects_zero_amount(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Payment(
            UuidIdentifier::fromString(OrderMother::PAYMENT_ID),
            Money::zero(),
            OrderMother::now(),
        );
    }

}
