<?php

declare(strict_types=1);

namespace App\Tests\Order\Domain\Entity\Order;

use App\Common\Domain\Exception\InvalidArgumentException;
use App\Order\Domain\Entity\Order\OrderSnapshot;
use App\Order\Domain\ValueObject\Order\OrderStatus;
use App\Tests\Order\Domain\Support\Order\Mother\OrderMother;
use PHPUnit\Framework\TestCase;

final class OrderSnapshotTest extends TestCase
{
    public function test_accepts_valid_order_states(): void
    {
        $orders = [
            OrderMother::draftWithReleasedEvents(),
            OrderMother::submitted(),
            OrderMother::paid(),
            OrderMother::completed(),
            OrderMother::canceled(),
        ];

        foreach ($orders as $order) {
            self::assertSame($order->status, $order->toSnapshot()->status);
        }
    }

    public function test_rejects_paid_order_without_payment(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->snapshotWith(status: OrderStatus::Paid, payment: null);
    }

    public function test_rejects_draft_order_with_payment(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->snapshotWith(status: OrderStatus::Draft, payment: OrderMother::payment());
    }

    public function test_rejects_payment_amount_mismatch(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->snapshotWith(status: OrderStatus::Paid, payment: OrderMother::payment(1000));
    }

    public function test_rejects_canceled_order_without_reason(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->snapshotWith(
            status: OrderStatus::Canceled,
            payment: null,
            cancelReason: null,
        );
    }

    public function test_rejects_non_canceled_order_with_reason(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->snapshotWith(
            status: OrderStatus::Draft,
            payment: null,
            cancelReason: \App\Common\Domain\ValueObject\StringValue::fromString('reason', 'Cancellation reason'),
        );
    }

    public function test_rejects_delivery_time_before_creation(): void
    {
        $snapshot = OrderMother::paid()->toSnapshot();

        $this->expectException(InvalidArgumentException::class);

        new OrderSnapshot(
            $snapshot->id,
            $snapshot->accountEmail,
            $snapshot->deliveryAddress,
            $snapshot->deliveryTime,
            $snapshot->items,
            $snapshot->status,
            $snapshot->payment,
            $snapshot->cancelReason,
            $snapshot->deliveryTime,
            $snapshot->updatedAt,
        );
    }

    public function test_copies_items_collection(): void
    {
        $order = OrderMother::draftWithReleasedEvents();
        $items = OrderMother::items();

        $snapshot = new OrderSnapshot(
            $order->id,
            $order->accountEmail,
            $order->deliveryAddress,
            $order->deliveryTime,
            $items,
            $order->status,
            $order->payment,
            $order->cancelReason,
            $order->createdAt,
            $order->updatedAt,
        );

        $items->add(OrderMother::item(OrderMother::SECOND_ITEM_ID));

        self::assertCount(1, $snapshot->items);
    }

    private function snapshotWith(
        OrderStatus $status,
        ?\App\Order\Domain\Entity\Payment\Payment $payment,
        ?\App\Common\Domain\ValueObject\StringValue $cancelReason = null,
    ): OrderSnapshot {
        $snapshot = OrderMother::draftWithReleasedEvents()->toSnapshot();

        return new OrderSnapshot(
            $snapshot->id,
            $snapshot->accountEmail,
            $snapshot->deliveryAddress,
            $snapshot->deliveryTime,
            $snapshot->items,
            $status,
            $payment,
            $cancelReason,
            $snapshot->createdAt,
            $snapshot->updatedAt,
        );
    }
}
