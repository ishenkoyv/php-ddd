<?php

declare(strict_types=1);

namespace App\Tests\Order\Domain\Factory\Order;

use App\Common\Domain\Exception\InvalidArgumentException;
use App\Order\Domain\Event\Order\OrderCreatedEvent;
use App\Order\Domain\Factory\Order\OrderFactory;
use App\Order\Domain\ValueObject\Order\OrderStatus;
use App\Tests\Order\Domain\Support\Order\Mother\OrderMother;
use App\Tests\Order\Domain\Support\Order\SequenceIdGenerator;
use PHPUnit\Framework\TestCase;

final class OrderFactoryTest extends TestCase
{
    public function test_creates_order_with_generated_id_and_clock_time(): void
    {
        $factory = new OrderFactory(new SequenceIdGenerator());

        $order = $factory->create(
            OrderMother::email(),
            OrderMother::address(),
            OrderMother::deliveryTime(),
            OrderMother::items(),
        );

        self::assertSame('00000000-0000-4000-8000-000000000001', $order->id->value());
        self::assertSame(OrderStatus::Draft, $order->status);
        self::assertInstanceOf(\DateTimeImmutable::class, $order->createdAt);
        self::assertNull($order->updatedAt);
        self::assertCount(1, $order->pendingDomainEvents());
        self::assertInstanceOf(OrderCreatedEvent::class, $order->pendingDomainEvents()->toArray()[0]);
    }

    public function test_rejects_empty_items(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new OrderFactory(new SequenceIdGenerator()))->create(
            OrderMother::email(),
            OrderMother::address(),
            OrderMother::deliveryTime(),
            OrderMother::emptyItems(),
        );
    }

    public function test_rejects_delivery_time_that_is_not_in_future(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new OrderFactory(new SequenceIdGenerator()))->create(
            OrderMother::email(),
            OrderMother::address(),
            OrderMother::now(),
            OrderMother::items(),
        );
    }

    public function test_generates_unique_order_ids(): void
    {
        $factory = new OrderFactory(new SequenceIdGenerator());

        $first = $factory->create(
            OrderMother::email(),
            OrderMother::address(),
            OrderMother::deliveryTime(),
            OrderMother::items(),
        );
        $second = $factory->create(
            OrderMother::email(),
            OrderMother::address(),
            OrderMother::deliveryTime(),
            OrderMother::items(),
        );

        self::assertNotSame($first->id->value(), $second->id->value());
    }
}
