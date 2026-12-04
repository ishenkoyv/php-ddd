<?php

declare(strict_types=1);

namespace App\Tests\Order\Domain\Event\Order;

use App\Common\Domain\Exception\PolicyException;
use App\Common\Domain\ValueObject\Email;
use App\Common\Domain\ValueObject\Money;
use App\Common\Domain\ValueObject\StringValue;
use App\Order\Domain\Event\Order\OrderCanceledEvent;
use App\Order\Domain\Event\Order\OrderCompletedEvent;
use App\Order\Domain\Event\Order\OrderCreatedEvent;
use App\Order\Domain\Event\Order\OrderDetailsChangedEvent;
use App\Order\Domain\Event\Order\OrderItemsUpdatedEvent;
use App\Order\Domain\Event\Order\OrderPaidEvent;
use App\Order\Domain\Event\Order\OrderSubmittedEvent;
use App\Order\Domain\Policy\Order\OrderCancellationPolicy;
use App\Tests\Order\Domain\Support\Order\Mother\OrderMother;
use PHPUnit\Framework\TestCase;

final class OrderEventsTest extends TestCase
{
    public function test_order_created_event_contains_creation_payload(): void
    {
        $order = OrderMother::draft();

        $events = $order->releaseDomainEvents();

        self::assertCount(1, $events);
        $event = $events[0];
        self::assertInstanceOf(OrderCreatedEvent::class, $event);
        self::assertSame(OrderCreatedEvent::NAME, $event->eventName());
        self::assertSame(OrderMother::ORDER_ID, $event->aggregateId()->value());
        self::assertInstanceOf(\DateTimeImmutable::class, $event->occurredAt());
        self::assertSame(1, $event->items->count());
        self::assertTrue($event->accountEmail->equals(OrderMother::email()));
        self::assertTrue($event->deliveryAddress->equals(OrderMother::address()));
        self::assertInstanceOf(\DateTimeImmutable::class, $event->deliveryTime);
    }

    public function test_release_clears_pending_events(): void
    {
        $order = OrderMother::draft();

        self::assertCount(1, $order->pendingDomainEvents());
        self::assertCount(1, $order->releaseDomainEvents());
        self::assertCount(0, $order->pendingDomainEvents());
        self::assertSame([], $order->releaseDomainEvents());
    }

    public function test_item_added_event_contains_updated_items(): void
    {
        $order = OrderMother::draftWithReleasedEvents();

        $order->addItem(OrderMother::addItemPolicy(), OrderMother::item(OrderMother::SECOND_ITEM_ID));

        $events = $order->releaseDomainEvents();
        self::assertCount(1, $events);
        $event = $events[0];
        self::assertInstanceOf(OrderItemsUpdatedEvent::class, $event);
        self::assertSame(OrderItemsUpdatedEvent::NAME, $event->eventName());
        self::assertSame($order->items()->toArray(), $event->items->toArray());
    }

    public function test_details_changed_event_contains_updated_details(): void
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

        $events = $order->releaseDomainEvents();
        self::assertCount(1, $events);
        $event = $events[0];
        self::assertInstanceOf(OrderDetailsChangedEvent::class, $event);
        self::assertSame(OrderDetailsChangedEvent::NAME, $event->eventName());
        self::assertTrue($event->accountEmail->equals($email));
        self::assertTrue($event->deliveryAddress->equals($address));
        self::assertSame($deliveryTime, $event->deliveryTime);
    }

    public function test_submitted_event_contains_total_price(): void
    {
        $order = OrderMother::draftWithReleasedEvents();

        $order->submit(OrderMother::submissionPolicy());

        $events = $order->releaseDomainEvents();
        self::assertCount(1, $events);
        $event = $events[0];
        self::assertInstanceOf(OrderSubmittedEvent::class, $event);
        self::assertSame(OrderSubmittedEvent::NAME, $event->eventName());
        self::assertTrue($event->totalPrice->equals(Money::fromMinorUnits(2000)));
    }

    public function test_paid_event_contains_payment_id_and_amount(): void
    {
        $order = OrderMother::submitted();
        $payment = OrderMother::payment();

        $order->markPaid(OrderMother::paymentPolicy(), $payment);

        $events = $order->releaseDomainEvents();
        self::assertCount(1, $events);
        $event = $events[0];
        self::assertInstanceOf(OrderPaidEvent::class, $event);
        self::assertSame(OrderPaidEvent::NAME, $event->eventName());
        self::assertSame($payment->id->value(), $event->paymentId->value());
        self::assertTrue($event->amount->equals(Money::fromMinorUnits(2000)));
    }

    public function test_completed_event(): void
    {
        $order = OrderMother::paidWithPastDelivery();

        $order->complete(OrderMother::completionPolicy());

        $events = $order->releaseDomainEvents();
        self::assertCount(1, $events);
        self::assertInstanceOf(OrderCompletedEvent::class, $events[0]);
        self::assertSame(OrderCompletedEvent::NAME, $events[0]->eventName());
        self::assertInstanceOf(\DateTimeImmutable::class, $events[0]->occurredAt());
    }

    public function test_canceled_event_contains_reason(): void
    {
        $order = OrderMother::draftWithReleasedEvents();
        $reason = StringValue::fromString('Customer changed their mind.', 'Cancellation reason');

        $order->cancel(new OrderCancellationPolicy(), $reason);

        $events = $order->releaseDomainEvents();
        self::assertCount(1, $events);
        $event = $events[0];
        self::assertInstanceOf(OrderCanceledEvent::class, $event);
        self::assertSame(OrderCanceledEvent::NAME, $event->eventName());
        self::assertTrue($event->reason->equals($reason));
    }

    public function test_failed_transition_records_no_events(): void
    {
        $order = OrderMother::draftWithReleasedEvents();
        $order->submit(OrderMother::submissionPolicy());
        $order->releaseDomainEvents();

        try {
            $order->submit(OrderMother::submissionPolicy());
            self::fail('Expected submission of a submitted order to be denied.');
        } catch (PolicyException) {
            self::assertCount(0, $order->pendingDomainEvents());
        }
    }

    public function test_events_are_recorded_in_transition_order(): void
    {
        $order = OrderMother::draft();
        $order->addItem(OrderMother::addItemPolicy(), OrderMother::item(OrderMother::SECOND_ITEM_ID));

        $events = $order->releaseDomainEvents();

        self::assertCount(2, $events);
        self::assertInstanceOf(OrderCreatedEvent::class, $events[0]);
        self::assertInstanceOf(OrderItemsUpdatedEvent::class, $events[1]);
    }
}
