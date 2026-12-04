<?php

declare(strict_types=1);

namespace App\Tests\Order\Domain\Policy\Order;

use App\Order\Domain\Policy\Order\OrderCancellationPolicy;
use App\Tests\Order\Domain\Support\Order\Mother\OrderMother;
use PHPUnit\Framework\TestCase;

final class OrderPoliciesTest extends TestCase
{
    public function test_submission_policy_allows_valid_draft(): void
    {
        $policy = OrderMother::submissionPolicy();

        $decision = $policy->evaluate(OrderMother::draftWithReleasedEvents());

        self::assertTrue($decision->isAllowed());
    }

    public function test_submission_policy_denies_non_draft_order(): void
    {
        $policy = OrderMother::submissionPolicy();

        $decision = $policy->evaluate(OrderMother::submitted());

        self::assertFalse($decision->isAllowed());
        self::assertStringContainsString('draft', implode(' ', $decision->violations()));
    }

    public function test_cancellation_policy_allows_draft_and_submitted(): void
    {
        $policy = new OrderCancellationPolicy();

        self::assertTrue($policy->evaluate(OrderMother::draftWithReleasedEvents())->isAllowed());
        self::assertTrue($policy->evaluate(OrderMother::submitted())->isAllowed());
    }

    public function test_cancellation_policy_denies_paid_and_completed(): void
    {
        $policy = new OrderCancellationPolicy();

        self::assertFalse($policy->evaluate(OrderMother::paid())->isAllowed());
        self::assertFalse($policy->evaluate(OrderMother::completed())->isAllowed());
    }
}
