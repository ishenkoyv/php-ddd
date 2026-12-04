<?php

declare(strict_types=1);

namespace App\Tests\Common\Domain\ValueObject;

use App\Common\Domain\Exception\InvalidArgumentException;
use App\Common\Domain\ValueObject\Quantity;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class QuantityTest extends TestCase
{
    public function test_creates_positive_quantity(): void
    {
        self::assertSame(3, Quantity::fromInt(3)->value);
    }

    public function test_rejects_zero(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Quantity::fromInt(0);
    }

    #[DataProvider('negativeValues')]
    public function test_rejects_negative_values(int $value): void
    {
        $this->expectException(InvalidArgumentException::class);

        Quantity::fromInt($value);
    }

    /** @return iterable<string, array{int}> */
    public static function negativeValues(): iterable
    {
        yield 'minus one' => [-1];
        yield 'minus one hundred' => [-100];
    }

    public function test_equality(): void
    {
        self::assertTrue(Quantity::fromInt(2)->equals(Quantity::fromInt(2)));
        self::assertFalse(Quantity::fromInt(2)->equals(Quantity::fromInt(3)));
    }

    public function test_with_value_returns_a_new_instance(): void
    {
        $original = Quantity::fromInt(2);
        $updated = $original->withValue(5);

        self::assertSame(2, $original->value);
        self::assertSame(5, $updated->value);
        self::assertNotSame($original, $updated);
    }
}
