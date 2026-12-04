<?php

declare(strict_types=1);

namespace App\Tests\Common\Domain\ValueObject;

use App\Common\Domain\Exception\InvalidArgumentException;
use App\Common\Domain\ValueObject\StringValue;
use PHPUnit\Framework\TestCase;

final class StringValueTest extends TestCase
{
    public function test_trims_value(): void
    {
        $value = StringValue::fromString('  sample value  ', 'Sample');

        self::assertSame('sample value', $value->value);
    }

    public function test_rejects_empty_value(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Delivery address is required.');

        StringValue::fromString('   ', 'Delivery address');
    }

    public function test_rejects_too_long_value(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Delivery address is too long.');

        StringValue::fromString(str_repeat('a', 256), 'Delivery address');
    }

    public function test_accepts_custom_max_length(): void
    {
        $value = StringValue::fromString('12345', 'Code', maxLength: 5);

        self::assertSame('12345', $value->value);
    }

    public function test_can_allow_empty_value(): void
    {
        $value = StringValue::fromString('   ', 'Description', maxLength: 1000, allowEmpty: true);

        self::assertSame('', $value->value);
    }

    public function test_equality(): void
    {
        self::assertTrue(
            StringValue::fromString('Kyiv', 'Delivery address')
                ->equals(StringValue::fromString('Kyiv', 'Delivery address')),
        );
        self::assertFalse(
            StringValue::fromString('Kyiv', 'Delivery address')
                ->equals(StringValue::fromString('Lviv', 'Delivery address')),
        );
    }

    public function test_with_value_preserves_constraints(): void
    {
        $original = StringValue::fromString('reason', 'Cancellation reason');
        $updated = $original->withValue('other');

        self::assertSame('reason', $original->value);
        self::assertSame('other', $updated->value);
        self::assertNotSame($original, $updated);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Cancellation reason is too long.');

        $original->withValue(str_repeat('a', 256));
    }

    public function test_casts_to_string(): void
    {
        self::assertSame('Kyiv', (string) StringValue::fromString('Kyiv', 'Delivery address'));
    }
}
