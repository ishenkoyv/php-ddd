<?php

declare(strict_types=1);

namespace App\Tests\Order\Domain\Policy\Order;

use App\Common\Domain\Exception\InvalidArgumentException;
use App\Order\Domain\Policy\Order\PolicyDecision;
use PHPUnit\Framework\TestCase;

final class PolicyDecisionTest extends TestCase
{
    public function test_allow(): void
    {
        $decision = PolicyDecision::allow();

        self::assertTrue($decision->isAllowed());
        self::assertSame([], $decision->violations());
    }

    public function test_deny_with_violations(): void
    {
        $decision = PolicyDecision::deny('first reason', 'second reason');

        self::assertFalse($decision->isAllowed());
        self::assertSame(['first reason', 'second reason'], $decision->violations());
    }

    public function test_deny_requires_at_least_one_violation(): void
    {
        $this->expectException(InvalidArgumentException::class);

        PolicyDecision::deny();
    }
}
