<?php

declare(strict_types=1);

namespace App\Tests\Common\Domain\Identity;

use App\Common\Domain\Exception\InvalidArgumentException;
use App\Common\Domain\Identity\IdentifierInterface;
use App\Common\Domain\Identity\UuidIdentifier;
use PHPUnit\Framework\TestCase;

final class UuidIdentifierTest extends TestCase
{
    public function test_accepts_valid_uuid_and_normalizes_case(): void
    {
        $identifier = UuidIdentifier::fromString('AAAAAAAA-AAAA-4AAA-8AAA-AAAAAAAAAAAA');

        self::assertInstanceOf(IdentifierInterface::class, $identifier);
        self::assertSame('aaaaaaaa-aaaa-4aaa-8aaa-aaaaaaaaaaaa', $identifier->value);
        self::assertSame('aaaaaaaa-aaaa-4aaa-8aaa-aaaaaaaaaaaa', $identifier->value());
    }

    public function test_rejects_invalid_uuid(): void
    {
        $this->expectException(InvalidArgumentException::class);

        UuidIdentifier::fromString('not-a-uuid');
    }

    public function test_equality(): void
    {
        $id = UuidIdentifier::fromString('11111111-1111-4111-8111-111111111111');

        self::assertTrue($id->equals(UuidIdentifier::fromString('11111111-1111-4111-8111-111111111111')));
        self::assertFalse($id->equals(UuidIdentifier::fromString('22222222-2222-4222-8222-222222222222')));
    }

    public function test_casts_to_string(): void
    {
        self::assertSame(
            '11111111-1111-4111-8111-111111111111',
            (string) UuidIdentifier::fromString('11111111-1111-4111-8111-111111111111'),
        );
    }
}
