<?php

declare(strict_types=1);

namespace App\Order\Domain\Specification\Order;

use App\Order\Domain\Entity\Order\Order;
use App\Order\Domain\ValueObject\Order\OrderStatus;

final readonly class OrderCanBeCanceledSpecification extends AbstractOrderSpecification
{
    /** @var list<OrderStatus> */
    private array $allowedStatuses;

    /** @param list<OrderStatus>|null $allowedStatuses */
    public function __construct(?array $allowedStatuses = null)
    {
        $this->allowedStatuses = $allowedStatuses ?? [OrderStatus::Draft, OrderStatus::Submitted];
    }

    public function violations(Order $order): array
    {
        if (!$order->status->isOneOf(...$this->allowedStatuses)) {
            return ['Order cannot be canceled in its current status.'];
        }

        return [];
    }
}
