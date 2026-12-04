<?php

declare(strict_types=1);

namespace App\Tests\Order\Domain\Entity\Order;

use App\Common\Domain\Collection\ReadOnlyEntitiesCollection;
use App\Common\Domain\Exception\InvalidArgumentException;
use App\Common\Domain\Exception\PolicyException;
use App\Common\Domain\Identity\UuidIdentifier;
use App\Common\Domain\ValueObject\Email;
use App\Common\Domain\ValueObject\Money;
use App\Common\Domain\ValueObject\StringValue;
use App\Order\Domain\Entity\Order\Order;
use App\Order\Domain\Policy\Order\OrderCancellationPolicy;
use App\Order\Domain\Policy\Order\OrderPolicyInterface;
use App\Order\Domain\Policy\Order\PolicyDecision;
use App\Order\Domain\ValueObject\Order\OrderStatus;
use App\Tests\Order\Domain\Support\Order\Mother\OrderMother;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class OrderTest extends TestCase
{
    public function test_creates_draft_order_with_derived_values(): void
    {
        $order = OrderMother::draft();

        self::assertSame(OrderStatus::Draft, $order->status);
        self::assertSame(1, $order->getItemCount());
        self::assertTrue($order->getTotalPrice()->equals(Money::fromMinorUnits(2000)));
        self::assertFalse($order->status->isSubmitted());
        self::assertFalse($order->status->isPaid());
        self::assertFalse($order->status->isCompleted());
        self::assertFalse($order->status->isCanceled());
        self::assertNull($order->paymentId);
        self::assertNull($order->cancelReason);
        self::assertInstanceOf(\DateTimeImmutable::class, $order->createdAt);
        self::assertNull($order->updatedAt);
    }

    public function test_creation_requires_items(): void
    {
        $this->expectException(InvalidArgumentException::class);

        OrderMother::factory()->create(
            OrderMother::email(),
            OrderMother::address(),
            OrderMother::deliveryTime(),
            OrderMother::emptyItems(),
        );
    }

    public function test_creation_requires_future_delivery_time(): void
    {
        $this->expectException(InvalidArgumentException::class);

        OrderMother::factory()->create(
            OrderMother::email(),
            OrderMother::address(),
            OrderMother::now(),
            OrderMother::items(),
        );
    }

    public function test_total_price_sums_all_items(): void
    {
        $order = OrderMother::factory()->create(
            OrderMother::email(),
            OrderMother::address(),
            OrderMother::deliveryTime(),
            OrderMother::collection(
                OrderMother::item(OrderMother::ITEM_ID, quantity: 2, unitPrice: 1000),
                OrderMother::item(OrderMother::SECOND_ITEM_ID, quantity: 1, unitPrice: 550),
            ),
        );

        self::assertTrue($order->getTotalPrice()->equals(Money::fromMinorUnits(2550)));
        self::assertSame(2, $order->getItemCount());
    }

    /** @return iterable<string, array{Order, bool, bool, bool, bool}> */
    public static function projectionFlags(): iterable
    {
        yield 'draft' => [OrderMother::draftWithReleasedEvents(), false, false, false, false];
        yield 'submitted' => [OrderMother::submitted(), true, false, false, false];
        yield 'paid' => [OrderMother::paid(), true, true, false, false];
        yield 'completed' => [OrderMother::completed(), true, false, true, false];
        yield 'canceled' => [OrderMother::canceled(), false, false, false, true];
    }

    #[DataProvider('projectionFlags')]
    public function test_projection_flags(
        Order $order,
        bool $submitted,
        bool $paid,
        bool $completed,
        bool $canceled,
    ): void {
        self::assertSame($submitted, $order->status->isSubmitted());
        self::assertSame($paid, $order->status->isPaid());
        self::assertSame($completed, $order->status->isCompleted());
        self::assertSame($canceled, $order->status->isCanceled());
    }

    public function test_has_items(): void
    {
        self::assertTrue(OrderMother::draftWithReleasedEvents()->hasItems());
    }

    public function test_items_returns_a_read_only_collection(): void
    {
        $order = OrderMother::draftWithReleasedEvents();

        $items = $order->items();

        self::assertInstanceOf(ReadOnlyEntitiesCollection::class, $items);
        self::assertCount(1, $items);
    }

    public function test_delivery_time_state_methods(): void
    {
        $draft = OrderMother::draftWithReleasedEvents();
        self::assertTrue($draft->isDeliveryTimeInFuture());
        self::assertFalse($draft->hasDeliveryTimeArrived());

        $elapsed = OrderMother::paidWithPastDelivery();
        self::assertFalse($elapsed->isDeliveryTimeInFuture());
        self::assertTrue($elapsed->hasDeliveryTimeArrived());
    }

    public function test_add_item_in_draft(): void
    {
        $order = OrderMother::draftWithReleasedEvents();

        $order->addItem(OrderMother::addItemPolicy(), OrderMother::item(OrderMother::SECOND_ITEM_ID));

        self::assertSame(2, $order->getItemCount());
        self::assertNotNull($order->updatedAt);
    }

    public function test_remove_item_in_draft(): void
    {
        $items = OrderMother::collection(
            OrderMother::item(OrderMother::ITEM_ID),
            OrderMother::item(OrderMother::SECOND_ITEM_ID),
        );
        $order = OrderMother::draftWithItems($items);
        $order->releaseDomainEvents();

        $order->removeItem(
            OrderMother::removeItemPolicy(),
            UuidIdentifier::fromString(OrderMother::SECOND_ITEM_ID),
        );

        self::assertSame(1, $order->getItemCount());
        self::assertSame(OrderMother::ITEM_ID, $order->items()->toArray()[0]->id->value());
    }

    public function test_remove_last_item_is_rejected(): void
    {
        $this->expectException(PolicyException::class);

        OrderMother::draftWithReleasedEvents()->removeItem(
            OrderMother::removeItemPolicy(),
            UuidIdentifier::fromString(OrderMother::ITEM_ID),
        );
    }

    public function test_add_item_denied_after_submission(): void
    {
        $this->expectException(PolicyException::class);

        OrderMother::submitted()->addItem(
            OrderMother::addItemPolicy(),
            OrderMother::item(OrderMother::SECOND_ITEM_ID),
        );
    }

    public function test_change_details_in_draft(): void
    {
        $order = OrderMother::draftWithReleasedEvents();
        $email = Email::fromString('new@example.com');
        $address = StringValue::fromString('New address', 'Delivery address');
        $deliveryTime = new \DateTimeImmutable('+2 days');

        $order->changeDetails(
            OrderMother::changeDetailsPolicy(),
            $email,
            $address,
            $deliveryTime,
        );

        self::assertTrue($order->accountEmail->equals($email));
        self::assertTrue($order->deliveryAddress->equals($address));
        self::assertSame($deliveryTime, $order->deliveryTime);
        self::assertNotNull($order->updatedAt);
    }

    public function test_change_details_denied_after_submission(): void
    {
        $this->expectException(PolicyException::class);

        OrderMother::submitted()->changeDetails(
            OrderMother::changeDetailsPolicy(),
            Email::fromString('new@example.com'),
            StringValue::fromString('New address', 'Delivery address'),
            new \DateTimeImmutable('+2 days'),
        );
    }

    public function test_submit_transitions_order_to_submitted(): void
    {
        $order = OrderMother::draftWithReleasedEvents();

        $order->submit(OrderMother::submissionPolicy());

        self::assertSame(OrderStatus::Submitted, $order->status);
        self::assertTrue($order->status->isSubmitted());
        self::assertFalse($order->status->isPaid());
        self::assertNotNull($order->updatedAt);
    }

    public function test_submit_twice_is_denied(): void
    {
        $this->expectException(PolicyException::class);

        OrderMother::submitted()->submit(OrderMother::submissionPolicy());
    }

    public function test_mark_paid_requires_submitted_order(): void
    {
        $this->expectException(PolicyException::class);

        OrderMother::draftWithReleasedEvents()->markPaid(OrderMother::paymentPolicy(),
            OrderMother::payment(),
        );
    }

    public function test_mark_paid_transitions_order_to_paid(): void
    {
        $order = OrderMother::submitted();
        $payment = OrderMother::payment();

        $order->markPaid(OrderMother::paymentPolicy(), $payment);

        self::assertSame(OrderStatus::Paid, $order->status);
        self::assertTrue($order->status->isPaid());
        self::assertTrue($order->status->isSubmitted());
        self::assertSame($payment, $order->payment);

        if ($order->paymentId === null) {
            self::fail('Expected the order to expose a payment id.');
        }

        self::assertSame($payment->id->value(), $order->paymentId->value());
    }

    public function test_mark_paid_rejects_payment_amount_mismatch(): void
    {
        $this->expectException(InvalidArgumentException::class);

        OrderMother::submitted()->markPaid(OrderMother::paymentPolicy(),
            OrderMother::payment(1000),
        );
    }

    public function test_complete_requires_paid_order(): void
    {
        $this->expectException(PolicyException::class);

        OrderMother::submitted()->complete(OrderMother::completionPolicy());
    }

    public function test_complete_requires_delivery_time_to_have_arrived(): void
    {
        $this->expectException(PolicyException::class);

        OrderMother::paid()->complete(OrderMother::completionPolicy());
    }

    public function test_complete_transitions_order_to_completed(): void
    {
        $order = OrderMother::paidWithPastDelivery();

        $order->complete(OrderMother::completionPolicy());

        self::assertSame(OrderStatus::Completed, $order->status);
        self::assertTrue($order->status->isCompleted());
        self::assertFalse($order->status->isPaid());
        self::assertNotNull($order->updatedAt);
    }

    public function test_cancel_draft_order(): void
    {
        $order = OrderMother::draftWithReleasedEvents();
        $reason = StringValue::fromString('Customer changed their mind.', 'Cancellation reason');

        $order->cancel(new OrderCancellationPolicy(), $reason);

        self::assertSame(OrderStatus::Canceled, $order->status);
        self::assertTrue($order->status->isCanceled());

        if ($order->cancelReason === null) {
            self::fail('Expected the order to expose a cancellation reason.');
        }

        self::assertTrue($order->cancelReason->equals($reason));
    }

    public function test_cancel_submitted_order(): void
    {
        $order = OrderMother::submitted();

        $order->cancel(
            new OrderCancellationPolicy(),
            StringValue::fromString('Out of stock.', 'Cancellation reason'),
        );

        self::assertSame(OrderStatus::Canceled, $order->status);
        self::assertTrue($order->status->isCanceled());
    }

    public function test_cancel_paid_order_is_denied(): void
    {
        $this->expectException(PolicyException::class);

        OrderMother::paid()->cancel(
            new OrderCancellationPolicy(),
            StringValue::fromString('Too late.', 'Cancellation reason'),
        );
    }

    public function test_cancel_completed_order_is_denied(): void
    {
        $this->expectException(PolicyException::class);

        OrderMother::completed()->cancel(
            new OrderCancellationPolicy(),
            StringValue::fromString('Too late.', 'Cancellation reason'),
        );
    }

    public function test_apply_policy_uses_double_dispatch_with_the_same_order(): void
    {
        $order = OrderMother::draftWithReleasedEvents();
        $policy = new class implements OrderPolicyInterface {
            public ?Order $receivedOrder = null;

            public function evaluate(Order $order): PolicyDecision
            {
                $this->receivedOrder = $order;

                return PolicyDecision::allow();
            }
        };

        $decision = $order->applyPolicy($policy);

        self::assertTrue($decision->isAllowed());
        self::assertSame($order, $policy->receivedOrder);
    }

    public function test_policy_denial_exception_contains_reason(): void
    {
        try {
            OrderMother::draftWithReleasedEvents()->markPaid(OrderMother::paymentPolicy(),
                OrderMother::payment(),
            );

            self::fail('Expected payment of a draft order to be denied.');
        } catch (PolicyException $exception) {
            self::assertStringContainsString('submitted', $exception->getMessage());
        }
    }

    public function test_identity_uses_identifier(): void
    {
        $order = OrderMother::draftWithReleasedEvents();
        $same = new Order(
            UuidIdentifier::fromString(OrderMother::ORDER_ID),
            OrderMother::email(),
            OrderMother::address(),
            OrderMother::deliveryTime(),
            OrderMother::items(),
        );
        $other = new Order(
            UuidIdentifier::fromString('55555555-5555-4555-8555-555555555555'),
            OrderMother::email(),
            OrderMother::address(),
            OrderMother::deliveryTime(),
            OrderMother::items(),
        );

        self::assertSame($order->id->value(), $same->id->value());
        self::assertNotSame($order->id->value(), $other->id->value());
    }

    public function test_constructor_rejects_empty_items(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Order(
            UuidIdentifier::fromString(OrderMother::ORDER_ID),
            OrderMother::email(),
            OrderMother::address(),
            OrderMother::deliveryTime(),
            OrderMother::emptyItems(),
        );
    }

    public function test_constructor_rejects_delivery_time_before_creation(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Order(
            UuidIdentifier::fromString(OrderMother::ORDER_ID),
            OrderMother::email(),
            OrderMother::address(),
            OrderMother::now()->modify('-1 day'),
            OrderMother::items(),
        );
    }
}
