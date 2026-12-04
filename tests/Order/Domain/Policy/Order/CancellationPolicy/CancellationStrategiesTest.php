<?php

declare(strict_types=1);

namespace App\Tests\Order\Domain\Policy\Order\CancellationPolicy;

use App\Common\Domain\ValueObject\StringValue;
use App\Order\Domain\Policy\Order\CancellationPolicy\CancelWithBonusesCompensation;
use App\Order\Domain\Policy\Order\CancellationPolicy\CancelWithoutRefund;
use App\Order\Domain\Policy\Order\CancellationPolicy\CancelWithRefund;
use App\Order\Domain\Policy\Order\OrderCancellationPolicyInterface;
use App\Order\Domain\ValueObject\Order\OrderStatus;
use App\Tests\Order\Domain\Support\Order\Mother\OrderMother;
use PHPUnit\Framework\TestCase;

final class CancellationStrategiesTest extends TestCase
{
    public function test_cancel_without_refund_allows_draft_only(): void
    {
        $policy = new CancelWithoutRefund();

        self::assertTrue($policy->evaluate(OrderMother::draftWithReleasedEvents())->isAllowed());
        self::assertFalse($policy->evaluate(OrderMother::submitted())->isAllowed());
        self::assertFalse($policy->evaluate(OrderMother::paid())->isAllowed());
    }

    public function test_cancel_with_bonuses_compensation_allows_submitted_only(): void
    {
        $policy = new CancelWithBonusesCompensation();

        self::assertFalse($policy->evaluate(OrderMother::draftWithReleasedEvents())->isAllowed());
        self::assertTrue($policy->evaluate(OrderMother::submitted())->isAllowed());
        self::assertFalse($policy->evaluate(OrderMother::paid())->isAllowed());
    }

    public function test_cancel_with_refund_allows_paid_only(): void
    {
        $policy = new CancelWithRefund();

        self::assertFalse($policy->evaluate(OrderMother::draftWithReleasedEvents())->isAllowed());
        self::assertFalse($policy->evaluate(OrderMother::submitted())->isAllowed());
        self::assertTrue($policy->evaluate(OrderMother::paid())->isAllowed());
    }

    public function test_refund_strategy_can_cancel_paid_order(): void
    {
        $order = OrderMother::paid();

        $order->cancel(
            new CancelWithRefund(),
            StringValue::fromString('Customer requested a refund.', 'Cancellation reason'),
        );

        self::assertSame(OrderStatus::Canceled, $order->status);
        self::assertTrue($order->status->isCanceled());
        self::assertNotNull($order->payment);
    }

    public function test_strategies_implement_cancellation_policy_interface(): void
    {
        self::assertInstanceOf(OrderCancellationPolicyInterface::class, new CancelWithoutRefund());
        self::assertInstanceOf(OrderCancellationPolicyInterface::class, new CancelWithBonusesCompensation());
        self::assertInstanceOf(OrderCancellationPolicyInterface::class, new CancelWithRefund());
    }
}
