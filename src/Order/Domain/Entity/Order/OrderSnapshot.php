<?php

declare(strict_types=1);

namespace App\Order\Domain\Entity\Order;

use App\Common\Domain\Exception\InvalidArgumentException;
use App\Common\Domain\Identity\IdentifierInterface;
use App\Common\Domain\ValueObject\Email;
use App\Common\Domain\ValueObject\Money;
use App\Common\Domain\ValueObject\StringValue;
use App\Order\Domain\Collection\ShopItemsCollection;
use App\Order\Domain\Entity\Payment\Payment;
use App\Order\Domain\ValueObject\Order\OrderStatus;

final readonly class OrderSnapshot
{
    public ShopItemsCollection $items;

    public function __construct(
        public IdentifierInterface $id,
        public Email $accountEmail,
        public StringValue $deliveryAddress,
        public \DateTimeImmutable $deliveryTime,
        ShopItemsCollection $items,
        public OrderStatus $status,
        public ?Payment $payment,
        public ?StringValue $cancelReason,
        public \DateTimeImmutable $createdAt,
        public ?\DateTimeImmutable $updatedAt,
    ) {
        $this->items = $items->copy();

        if ($this->items->isEmpty()) {
            throw new InvalidArgumentException('An order must contain at least one item.');
        }

        if ($this->deliveryTime <= $this->createdAt) {
            throw new InvalidArgumentException('Delivery time must be after order creation time.');
        }

        if ($this->updatedAt !== null && $this->updatedAt < $this->createdAt) {
            throw new InvalidArgumentException('Order update time cannot be before creation time.');
        }

        $requiresPayment = $this->status->isOneOf(OrderStatus::Paid, OrderStatus::Completed);

        if ($requiresPayment && $this->payment === null) {
            throw new InvalidArgumentException('Paid and completed orders must have a payment.');
        }

        if ($this->status->isOneOf(OrderStatus::Draft, OrderStatus::Submitted) && $this->payment !== null) {
            throw new InvalidArgumentException('Draft and submitted orders cannot have a payment.');
        }

        if ($this->status->isCanceled() && $this->cancelReason === null) {
            throw new InvalidArgumentException('Canceled orders must have a cancellation reason.');
        }

        if (!$this->status->isCanceled() && $this->cancelReason !== null) {
            throw new InvalidArgumentException('Only canceled orders can have a cancellation reason.');
        }

        if ($this->payment !== null && !$this->payment->amount->equals($this->totalPrice())) {
            throw new InvalidArgumentException('Payment amount must match the order total.');
        }
    }

    private function totalPrice(): Money
    {
        $total = null;

        foreach ($this->items as $item) {
            $lineTotal = $item->lineTotal();
            $total = $total === null ? $lineTotal : $total->add($lineTotal);
        }

        if ($total === null) {
            throw new InvalidArgumentException('An order must contain at least one item.');
        }

        return $total;
    }
}
