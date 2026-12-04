<?php

declare(strict_types=1);

namespace App\Tests\Order\Domain\Exception\Order;

use App\Common\Domain\Exception\DomainExceptionInterface;
use App\Common\Domain\Exception\DomainValidationExceptionInterface;
use App\Order\Domain\Exception\Order\StatusTransactionException;
use PHPUnit\Framework\TestCase;

final class StatusTransactionExceptionTest extends TestCase
{
    public function test_is_a_domain_validation_exception(): void
    {
        $exception = new StatusTransactionException('Cannot transition order.');

        self::assertInstanceOf(DomainExceptionInterface::class, $exception);
        self::assertInstanceOf(DomainValidationExceptionInterface::class, $exception);
    }
}
