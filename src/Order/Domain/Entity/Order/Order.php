<?php

declare(strict_types=1);

namespace App\Order\Domain\Entity\Order;

use App\Common\Domain\Collection\ReadOnlyEntitiesCollection;
use App\Common\Domain\Event\DomainEventInterface;
use App\Common\Domain\Event\DomainEvents;
use App\Common\Domain\Exception\InvalidArgumentException;
use App\Common\Domain\Exception\PolicyException;
use App\Common\Domain\Identity\IdentifierInterface;
use App\Common\Domain\ValueObject\Email;
use App\Common\Domain\ValueObject\Money;
use App\Common\Domain\ValueObject\StringValue;
use App\Order\Domain\Collection\ShopItemsCollection;
use App\Order\Domain\Entity\Payment\Payment;
use App\Order\Domain\Entity\ShopItem\ShopItem;
use App\Order\Domain\Event\Order\OrderCanceledEvent;
use App\Order\Domain\Event\Order\OrderCompletedEvent;
use App\Order\Domain\Event\Order\OrderCreatedEvent;
use App\Order\Domain\Event\Order\OrderDetailsChangedEvent;
use App\Order\Domain\Event\Order\OrderItemsUpdatedEvent;
use App\Order\Domain\Event\Order\OrderPaidEvent;
use App\Order\Domain\Event\Order\OrderSubmittedEvent;
use App\Order\Domain\Exception\Order\StatusTransactionException;
use App\Order\Domain\Policy\Order\AddOrderItemPolicyInterface;
use App\Order\Domain\Policy\Order\ChangeOrderDetailsPolicyInterface;
use App\Order\Domain\Policy\Order\OrderCancellationPolicyInterface;
use App\Order\Domain\Policy\Order\OrderCompletionPolicyInterface;
use App\Order\Domain\Policy\Order\OrderPaymentPolicyInterface;
use App\Order\Domain\Policy\Order\OrderPolicyInterface;
use App\Order\Domain\Policy\Order\OrderSubmissionPolicyInterface;
use App\Order\Domain\Policy\Order\PolicyDecision;
use App\Order\Domain\Policy\Order\RemoveOrderItemPolicyInterface;
use App\Order\Domain\Port\Api\Order\Entity\OrderInterface;
use App\Order\Domain\ValueObject\Order\OrderStatus;

final class Order implements OrderInterface
{
    private DomainEvents $domainEvents;

    public private(set) OrderStatus $status = OrderStatus::Draft;
    public private(set) ?Payment $payment = null;
    public private(set) ?StringValue $cancelReason = null;
    public private(set) \DateTimeImmutable $createdAt;
    public private(set) ?\DateTimeImmutable $updatedAt = null;

    private ShopItemsCollection $items {
        set (ShopItemsCollection $value) {
            if ($value->isEmpty()) {
                throw new InvalidArgumentException('An order must contain at least one item.');
            }

            $this->items = $value->copy();
        }
    }

    public private(set) \DateTimeImmutable $deliveryTime {
        set (\DateTimeImmutable $value) {
            if ($value <= new \DateTimeImmutable()) {
                throw new InvalidArgumentException('Delivery time must be in the future.');
            }

            $this->deliveryTime = $value;
        }
    }

    public function __construct(
        public private(set) IdentifierInterface $id,
        public private(set) Email $accountEmail,
        public private(set) StringValue $deliveryAddress,
        \DateTimeImmutable $deliveryTime,
        ShopItemsCollection $items,
    ) {
        $this->items = $items;
        $this->createdAt = new \DateTimeImmutable();
        $this->deliveryTime = $deliveryTime;

        $this->domainEvents = DomainEvents::empty();
        $this->addEvent(new OrderCreatedEvent(
            $this->id,
            $this->createdAt,
            $this->items(),
            $this->accountEmail,
            $this->deliveryAddress,
            $this->deliveryTime,
        ));
    }

    public ?IdentifierInterface $paymentId {
        get => $this->payment?->id;
    }

    public function getTotalPrice(): Money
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

    /** @return ReadOnlyEntitiesCollection<ShopItem> */
    public function items(): ReadOnlyEntitiesCollection
    {
        return new ReadOnlyEntitiesCollection($this->items);
    }

    public function toSnapshot(): OrderSnapshot
    {
        return new OrderSnapshot(
            $this->id,
            $this->accountEmail,
            $this->deliveryAddress,
            $this->deliveryTime,
            $this->items,
            $this->status,
            $this->payment,
            $this->cancelReason,
            $this->createdAt,
            $this->updatedAt,
        );
    }

    public function getItemCount(): int
    {
        return $this->items->count();
    }

    public function hasItems(): bool
    {
        return !$this->items->isEmpty();
    }

    public function isDeliveryTimeInFuture(): bool
    {
        return $this->deliveryTime > new \DateTimeImmutable();
    }

    public function hasDeliveryTimeArrived(): bool
    {
        return $this->deliveryTime <= new \DateTimeImmutable();
    }

    public function addItem(AddOrderItemPolicyInterface $addItemPolicy, ShopItem $item): void
    {
        $now = new \DateTimeImmutable();
        $policyEvaluationResult = $addItemPolicy->evaluate($this);

        if (!$policyEvaluationResult->isAllowed()) {
            throw new PolicyException($policyEvaluationResult->violations(), 'Item cannot be added');
        }

        $this->items->add($item);
        $this->updatedAt = $now;

        $this->addEvent(new OrderItemsUpdatedEvent($this->id, $now, $this->items()));
    }

    public function removeItem(RemoveOrderItemPolicyInterface $removeItemPolicy, IdentifierInterface $itemId): void
    {
        $now = new \DateTimeImmutable();
        $policyEvaluationResult = $removeItemPolicy->evaluate($this);

        if (!$policyEvaluationResult->isAllowed()) {
            throw new PolicyException($policyEvaluationResult->violations(), 'Item cannot be removed');
        }

        $this->items->remove($itemId->value());
        $this->updatedAt = $now;

        $this->addEvent(new OrderItemsUpdatedEvent($this->id, $now, $this->items()));
    }

    public function changeDetails(
        ChangeOrderDetailsPolicyInterface $changeDetailsPolicy,
        Email $accountEmail,
        StringValue $deliveryAddress,
        \DateTimeImmutable $deliveryTime,
    ): void {
        $now = new \DateTimeImmutable();
        $policyEvaluationResult = $changeDetailsPolicy->evaluate($this);

        if (!$policyEvaluationResult->isAllowed()) {
            throw new PolicyException($policyEvaluationResult->violations(), 'Order details cannot be changed');
        }

        $this->accountEmail = $accountEmail;
        $this->deliveryAddress = $deliveryAddress;
        $this->deliveryTime = $deliveryTime;
        $this->updatedAt = $now;

        $this->addEvent(new OrderDetailsChangedEvent(
            $this->id,
            $now,
            $accountEmail,
            $deliveryAddress,
            $deliveryTime,
        ));
    }

    public function submit(OrderSubmissionPolicyInterface $submissionPolicy): void
    {
        $now = new \DateTimeImmutable();
        $policyEvaluationResult = $submissionPolicy->evaluate($this);

        if (!$policyEvaluationResult->isAllowed()) {
            throw new PolicyException($policyEvaluationResult->violations(), 'Order cannot be submitted');
        }

        $this->changeStatusTo(OrderStatus::Submitted, $now);

        $this->addEvent(new OrderSubmittedEvent($this->id, $now, $this->getTotalPrice()));
    }

    public function markPaid(OrderPaymentPolicyInterface $paymentPolicy, Payment $payment): void
    {
        $now = new \DateTimeImmutable();
        $policyEvaluationResult = $paymentPolicy->evaluate($this);

        if (!$policyEvaluationResult->isAllowed()) {
            throw new PolicyException($policyEvaluationResult->violations(), 'Order cannot be paid');
        }

        if (!$payment->amount->equals($this->getTotalPrice())) {
            throw new InvalidArgumentException('Payment amount must match the order total.');
        }

        $this->changeStatusTo(OrderStatus::Paid, $now);
        $this->payment = $payment;

        $this->addEvent(new OrderPaidEvent($this->id, $now, $payment->id, $payment->amount));
    }

    public function complete(OrderCompletionPolicyInterface $completionPolicy): void
    {
        $now = new \DateTimeImmutable();
        $policyEvaluationResult = $completionPolicy->evaluate($this);

        if (!$policyEvaluationResult->isAllowed()) {
            throw new PolicyException($policyEvaluationResult->violations(), 'Order cannot be completed');
        }

        $this->changeStatusTo(OrderStatus::Completed, $now);

        $this->addEvent(new OrderCompletedEvent($this->id, $now));
    }

    public function cancel(OrderCancellationPolicyInterface $cancellationPolicy, StringValue $reason): void
    {
        $now = new \DateTimeImmutable();
        $policyEvaluationResult = $cancellationPolicy->evaluate($this);

        if (!$policyEvaluationResult->isAllowed()) {
            throw new PolicyException($policyEvaluationResult->violations(), 'Order cannot be canceled');
        }

        $this->changeStatusTo(OrderStatus::Canceled, $now);
        $this->cancelReason = $reason;

        $this->addEvent(new OrderCanceledEvent($this->id, $now, $reason));
    }

    public function applyPolicy(OrderPolicyInterface $policy): PolicyDecision
    {
        return $policy->evaluate($this);
    }

    public function pendingDomainEvents(): DomainEvents
    {
        return $this->domainEvents;
    }

    /** @return list<DomainEventInterface> */
    public function releaseDomainEvents(): array
    {
        $events = $this->domainEvents->toArray();
        $this->domainEvents = DomainEvents::empty();

        return $events;
    }

    private function changeStatusTo(OrderStatus $target, \DateTimeImmutable $now): void
    {
        if (!$this->status->canTransitionTo($target)) {
            throw new StatusTransactionException(sprintf(
                'Cannot transition order from "%s" to "%s".',
                $this->status->value,
                $target->value,
            ));
        }

        $this->status = $target;
        $this->updatedAt = $now;
    }

    private function addEvent(DomainEventInterface $event): void
    {
        $this->domainEvents = $this->domainEvents->with($event);
    }
}
