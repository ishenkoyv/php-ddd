<?php

declare(strict_types=1);

namespace App\Tests\Common\Domain\Exception;

use App\Common\Domain\Exception\DomainExceptionInterface;
use App\Common\Domain\Exception\DomainValidationExceptionInterface;
use App\Common\Domain\Exception\InvalidArgumentException;
use App\Common\Domain\Exception\PolicyException;
use App\Common\Domain\Exception\SpecificationException;
use PHPUnit\Framework\TestCase;

final class DomainExceptionTest extends TestCase
{
    public function test_invalid_argument_exception_is_a_domain_exception(): void
    {
        $exception = new InvalidArgumentException('invalid argument');

        self::assertInstanceOf(DomainExceptionInterface::class, $exception);
        self::assertInstanceOf(DomainValidationExceptionInterface::class, $exception);
        self::assertInstanceOf(\DomainException::class, $exception);
    }

    public function test_validation_exceptions_implement_the_validation_interface(): void
    {
        $exceptions = [
            new InvalidArgumentException('invalid argument'),
            new PolicyException(['policy violation']),
            new SpecificationException(['specification violation']),
        ];

        foreach ($exceptions as $exception) {
            self::assertInstanceOf(DomainExceptionInterface::class, $exception);
            self::assertInstanceOf(DomainValidationExceptionInterface::class, $exception);
            self::assertInstanceOf(\DomainException::class, $exception);
        }
    }
}
