<?php

declare(strict_types=1);

namespace App\Tests\Common\Domain\ValueObject;

use App\Common\Domain\Exception\InvalidArgumentException;
use App\Common\Domain\ValueObject\Currency;
use App\Common\Domain\ValueObject\Money;
use App\Common\Domain\ValueObject\Quantity;
use PHPUnit\Framework\TestCase;

final class MoneyTest extends TestCase
{
    public function test_creates_from_minor_units(): void
    {
        $money = Money::fromMinorUnits(1999);

        self::assertSame(1999, $money->minorUnits);
        self::assertTrue($money->currency->equals(Currency::USD));
    }

    public function test_rejects_negative_amounts(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Money::fromMinorUnits(-1);
    }

    public function test_adds_money_in_the_same_currency(): void
    {
        $result = Money::fromMinorUnits(1000)->add(Money::fromMinorUnits(250));

        self::assertTrue($result->equals(Money::fromMinorUnits(1250)));
    }

    public function test_rejects_currency_mismatch_when_adding(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Money::fromMinorUnits(1000, Currency::USD)
            ->add(Money::fromMinorUnits(1000, Currency::EUR));
    }

    public function test_multiplies_by_quantity(): void
    {
        $result = Money::fromMinorUnits(1250)->multiply(Quantity::fromInt(3));

        self::assertTrue($result->equals(Money::fromMinorUnits(3750)));
    }

    public function test_equality_uses_amount_and_currency(): void
    {
        self::assertTrue(
            Money::fromMinorUnits(1000, Currency::USD)
                ->equals(Money::fromMinorUnits(1000, Currency::USD)),
        );

        self::assertFalse(
            Money::fromMinorUnits(1000, Currency::USD)
                ->equals(Money::fromMinorUnits(1000, Currency::EUR)),
        );
    }

    public function test_with_minor_units_returns_a_new_instance(): void
    {
        $original = Money::fromMinorUnits(1000);
        $updated = $original->withMinorUnits(2000);

        self::assertSame(1000, $original->minorUnits);
        self::assertSame(2000, $updated->minorUnits);
        self::assertNotSame($original, $updated);
    }

    public function test_zero_and_positive_predicates(): void
    {
        self::assertTrue(Money::zero()->isZero());
        self::assertFalse(Money::zero()->isPositive());
        self::assertTrue(Money::fromMinorUnits(1)->isPositive());
    }

    public function test_formats_minor_units(): void
    {
        self::assertSame('USD 12.34', Money::fromMinorUnits(1234)->format());
        self::assertSame('USD 0.05', Money::fromMinorUnits(5)->format());
    }
}
