<?php

declare(strict_types=1);

namespace App\Tests\Order\Domain\Specification\Order;

use App\Order\Domain\Specification\Order\OrderCanAddItemSpecification;
use App\Order\Domain\Specification\Order\OrderCanBeCanceledSpecification;
use App\Order\Domain\Specification\Order\OrderCanBeCompletedSpecification;
use App\Order\Domain\Specification\Order\OrderCanBePaidSpecification;
use App\Order\Domain\Specification\Order\OrderCanChangeDetailsSpecification;
use App\Order\Domain\Specification\Order\OrderCanRemoveItemSpecification;
use App\Order\Domain\ValueObject\Order\OrderStatus;
use App\Tests\Order\Domain\Support\Order\Mother\OrderMother;
use PHPUnit\Framework\TestCase;

final class OrderOperationSpecificationsTest extends TestCase
{
    public function test_add_item_specification_allows_draft_only(): void
    {
        $specification = new OrderCanAddItemSpecification();

        self::assertTrue($specification->isSatisfiedBy(OrderMother::draftWithReleasedEvents()));
        self::assertFalse($specification->isSatisfiedBy(OrderMother::submitted()));
    }

    public function test_remove_item_specification_requires_more_than_one_item(): void
    {
        $specification = new OrderCanRemoveItemSpecification();

        self::assertFalse($specification->isSatisfiedBy(OrderMother::draftWithReleasedEvents()));
    }

    public function test_change_details_specification_allows_draft_only(): void
    {
        $specification = new OrderCanChangeDetailsSpecification();

        self::assertTrue($specification->isSatisfiedBy(OrderMother::draftWithReleasedEvents()));
        self::assertFalse($specification->isSatisfiedBy(OrderMother::submitted()));
    }

    public function test_paid_specification_requires_submitted_order(): void
    {
        $specification = new OrderCanBePaidSpecification();

        self::assertTrue($specification->isSatisfiedBy(OrderMother::submitted()));
        self::assertFalse($specification->isSatisfiedBy(OrderMother::draftWithReleasedEvents()));
    }

    public function test_completed_specification_requires_paid_order_and_arrived_delivery(): void
    {
        self::assertTrue(
            (new OrderCanBeCompletedSpecification())->isSatisfiedBy(OrderMother::paidWithPastDelivery()),
        );
        self::assertFalse(
            (new OrderCanBeCompletedSpecification())->isSatisfiedBy(OrderMother::paid()),
        );
    }

    public function test_canceled_specification_uses_allowed_statuses(): void
    {
        $default = new OrderCanBeCanceledSpecification();
        self::assertTrue($default->isSatisfiedBy(OrderMother::draftWithReleasedEvents()));
        self::assertTrue($default->isSatisfiedBy(OrderMother::submitted()));
        self::assertFalse($default->isSatisfiedBy(OrderMother::paid()));

        $refundOnly = new OrderCanBeCanceledSpecification([OrderStatus::Paid]);
        self::assertTrue($refundOnly->isSatisfiedBy(OrderMother::paid()));
        self::assertFalse($refundOnly->isSatisfiedBy(OrderMother::submitted()));
    }
}
