<?php

declare(strict_types=1);

namespace App\Order\Domain\Factory\Order;

use App\Common\Domain\Event\DomainEvents;
use App\Order\Domain\Entity\Order\Order;
use App\Order\Domain\Entity\Order\OrderSnapshot;
use App\Order\Domain\Port\Api\Order\Factory\OrderRehydratorInterface;

final readonly class OrderRehydrator implements OrderRehydratorInterface
{
    public function rehydrate(OrderSnapshot $snapshot): Order
    {
        /** @var \ReflectionClass<Order> $reflection */
        $reflection = new \ReflectionClass(Order::class);

        /** @var Order $order */
        $order = $reflection->newInstanceWithoutConstructor();

        $this->setRawValue($order, 'id', $snapshot->id);
        $this->setRawValue($order, 'accountEmail', $snapshot->accountEmail);
        $this->setRawValue($order, 'deliveryAddress', $snapshot->deliveryAddress);
        $this->setRawValue($order, 'deliveryTime', $snapshot->deliveryTime);
        $this->setRawValue($order, 'items', $snapshot->items->copy());
        $this->setRawValue($order, 'status', $snapshot->status);
        $this->setRawValue($order, 'payment', $snapshot->payment);
        $this->setRawValue($order, 'cancelReason', $snapshot->cancelReason);
        $this->setRawValue($order, 'createdAt', $snapshot->createdAt);
        $this->setRawValue($order, 'updatedAt', $snapshot->updatedAt);
        $this->setRawValue($order, 'domainEvents', DomainEvents::empty());

        return $order;
    }

    private function setRawValue(Order $order, string $property, mixed $value): void
    {
        $reflectionProperty = new \ReflectionProperty(Order::class, $property);
        $reflectionProperty->setRawValue($order, $value);
    }
}
