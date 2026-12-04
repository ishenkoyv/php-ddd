<?php

declare(strict_types=1);

namespace App\Tests\Order\Domain\Factory\Order;

use App\Order\Domain\Factory\Order\OrderRehydrator;
use App\Order\Domain\ValueObject\Order\OrderStatus;
use App\Tests\Order\Domain\Support\Order\Mother\OrderMother;
use PHPUnit\Framework\TestCase;

final class OrderRehydratorTest extends TestCase
{
    public function test_rehydrates_all_valid_order_states(): void
    {
        $orders = [
            OrderMother::draftWithReleasedEvents(),
            OrderMother::submitted(),
            OrderMother::paid(),
            OrderMother::completed(),
            OrderMother::canceled(),
        ];
        $rehydrator = new OrderRehydrator();

        foreach ($orders as $order) {
            $rehydrated = $rehydrator->rehydrate($order->toSnapshot());

            self::assertSame($order->id->value(), $rehydrated->id->value());
            self::assertSame($order->status, $rehydrated->status);
            self::assertSame($order->getItemCount(), $rehydrated->getItemCount());
            self::assertCount(0, $rehydrated->pendingDomainEvents());
        }
    }

    public function test_rehydrated_paid_order_can_continue_lifecycle(): void
    {
        $rehydrated = (new OrderRehydrator())->rehydrate(OrderMother::paid()->toSnapshot());

        self::assertSame(OrderStatus::Paid, $rehydrated->status);
        self::assertNotNull($rehydrated->payment);
        self::assertNotNull($rehydrated->paymentId);
    }
}
