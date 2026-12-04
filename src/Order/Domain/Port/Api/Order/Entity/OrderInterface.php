<?php

declare(strict_types=1);

namespace App\Order\Domain\Port\Api\Order\Entity;

use App\Common\Domain\Collection\ReadOnlyEntitiesCollection;
use App\Common\Domain\Identity\IdentifierInterface;
use App\Common\Domain\ValueObject\Email;
use App\Common\Domain\ValueObject\Money;
use App\Common\Domain\ValueObject\StringValue;
use App\Order\Domain\Entity\Order\OrderSnapshot;
use App\Order\Domain\Entity\Payment\Payment;
use App\Order\Domain\Entity\ShopItem\ShopItem;
use App\Order\Domain\ValueObject\Order\OrderStatus;

interface OrderInterface
{
    public IdentifierInterface $id { get; }

    public Email $accountEmail { get; }

    public StringValue $deliveryAddress { get; }

    public \DateTimeImmutable $deliveryTime { get; }

    /** @return ReadOnlyEntitiesCollection<ShopItem> */
    public function items(): ReadOnlyEntitiesCollection;

    public OrderStatus $status { get; }

    public ?Payment $payment { get; }

    public ?StringValue $cancelReason { get; }

    public \DateTimeImmutable $createdAt { get; }

    public ?\DateTimeImmutable $updatedAt { get; }

    public ?IdentifierInterface $paymentId { get; }

    public function getTotalPrice(): Money;

    public function getItemCount(): int;

    public function toSnapshot(): OrderSnapshot;
}
