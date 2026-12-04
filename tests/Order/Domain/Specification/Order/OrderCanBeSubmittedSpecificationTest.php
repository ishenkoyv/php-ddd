<?php

declare(strict_types=1);

namespace App\Tests\Order\Domain\Specification\Order;

use App\Common\Domain\Exception\SpecificationException;
use App\Order\Domain\Specification\Order\OrderCanBeSubmittedSpecification;
use App\Tests\Order\Domain\Support\Order\Mother\OrderMother;
use PHPUnit\Framework\TestCase;

final class OrderCanBeSubmittedSpecificationTest extends TestCase
{
    public function test_draft_order_with_valid_data_is_satisfied(): void
    {
        $order = OrderMother::draftWithReleasedEvents();
        $specification = new OrderCanBeSubmittedSpecification();

        self::assertTrue($specification->isSatisfiedBy($order));
        self::assertSame([], $specification->violations($order));
    }

    public function test_submitted_order_is_not_satisfied(): void
    {
        $order = OrderMother::submitted();
        $specification = new OrderCanBeSubmittedSpecification();

        self::assertFalse($specification->isSatisfiedBy($order));
        self::assertStringContainsString('draft', implode(' ', $specification->violations($order)));
    }

    public function test_order_with_delivery_time_in_the_past_is_not_satisfied(): void
    {
        $order = OrderMother::paidWithPastDelivery();
        $specification = new OrderCanBeSubmittedSpecification();

        self::assertFalse($specification->isSatisfiedBy($order));
        self::assertStringContainsString('delivery time', implode(' ', $specification->violations($order)));
    }

    public function test_order_with_zero_total_is_not_satisfied(): void
    {
        $order = OrderMother::factory()->create(
            OrderMother::email(),
            OrderMother::address(),
            OrderMother::deliveryTime(),
            OrderMother::collection(OrderMother::item(unitPrice: 0)),
        );
        $specification = new OrderCanBeSubmittedSpecification();

        self::assertFalse($specification->isSatisfiedBy($order));
        self::assertStringContainsString('total', implode(' ', $specification->violations($order)));
    }

    public function test_non_order_candidate_is_not_satisfied(): void
    {
        $specification = new OrderCanBeSubmittedSpecification();

        self::assertFalse($specification->isSatisfiedBy(new \stdClass()));
    }

    public function test_assert_satisfied_by_throws_specification_exception(): void
    {
        $this->expectException(SpecificationException::class);

        (new OrderCanBeSubmittedSpecification())
            ->assertSatisfiedBy(OrderMother::submitted());
    }
}
