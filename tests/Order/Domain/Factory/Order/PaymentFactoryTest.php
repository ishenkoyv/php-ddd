<?php

declare(strict_types=1);

namespace App\Tests\Order\Domain\Factory\Order;

use App\Common\Domain\ValueObject\Money;
use App\Order\Domain\Factory\Order\PaymentFactory;
use App\Tests\Order\Domain\Support\Order\FixedIdGenerator;
use App\Tests\Order\Domain\Support\Order\Mother\OrderMother;
use PHPUnit\Framework\TestCase;

final class PaymentFactoryTest extends TestCase
{
    public function test_creates_payment_with_generated_id_and_clock_time(): void
    {
        $factory = new PaymentFactory(new FixedIdGenerator(OrderMother::PAYMENT_ID));

        $payment = $factory->create(Money::fromMinorUnits(2000));

        self::assertSame(OrderMother::PAYMENT_ID, $payment->id->value());
        self::assertTrue($payment->amount->equals(Money::fromMinorUnits(2000)));
        self::assertInstanceOf(\DateTimeImmutable::class, $payment->paidAt);
    }

}
