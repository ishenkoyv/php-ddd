<?php

declare(strict_types=1);

namespace App\Tests\Order\Domain\Support\Order;

use App\Common\Domain\Identity\IdentifierInterface;
use App\Order\Domain\Entity\Order\Order;
use App\Order\Domain\Port\Spi\Order\OrderRepositoryInterface;

final class InMemoryOrderRepository implements OrderRepositoryInterface
{
    /** @var array<string, Order> */
    private array $orders = [];

    public function save(Order $order): void
    {
        $this->orders[$order->id->value()] = $order;
    }

    public function findById(IdentifierInterface $id): ?Order
    {
        return $this->orders[$id->value()] ?? null;
    }

    /** @return list<Order> */
    public function all(): array
    {
        return array_values($this->orders);
    }
}
