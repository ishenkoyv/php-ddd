<?php

declare(strict_types=1);

namespace App\Tests\Common\Domain\ValueObject;

use App\Common\Domain\Exception\InvalidArgumentException;
use App\Common\Domain\ValueObject\Email;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class EmailTest extends TestCase
{
    public function test_normalizes_trimmed_email_to_lowercase(): void
    {
        $email = Email::fromString('  Customer@Example.COM  ');

        self::assertSame('customer@example.com', $email->value);
    }

    #[DataProvider('invalidEmails')]
    public function test_rejects_invalid_email(string $value): void
    {
        $this->expectException(InvalidArgumentException::class);

        Email::fromString($value);
    }

    /** @return iterable<string, array{string}> */
    public static function invalidEmails(): iterable
    {
        yield 'empty' => ['   '];
        yield 'no at sign' => ['customer.example.com'];
        yield 'no domain' => ['customer@'];
    }

    public function test_equality(): void
    {
        self::assertTrue(
            Email::fromString('customer@example.com')
                ->equals(Email::fromString('CUSTOMER@example.com')),
        );
        self::assertFalse(
            Email::fromString('customer@example.com')
                ->equals(Email::fromString('other@example.com')),
        );
    }

    public function test_with_value_returns_a_new_instance(): void
    {
        $original = Email::fromString('customer@example.com');
        $updated = $original->withValue('other@example.com');

        self::assertSame('customer@example.com', $original->value);
        self::assertSame('other@example.com', $updated->value);
        self::assertNotSame($original, $updated);
    }
}
