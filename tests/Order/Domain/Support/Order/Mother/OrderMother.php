<?php

declare(strict_types=1);

namespace App\Tests\Order\Domain\Support\Order\Mother;

use App\Common\Domain\Identity\UuidIdentifier;
use App\Common\Domain\ValueObject\Email;
use App\Common\Domain\ValueObject\Money;
use App\Common\Domain\ValueObject\Quantity;
use App\Common\Domain\ValueObject\StringValue;
use App\Order\Domain\Collection\ShopItemsCollection;
use App\Order\Domain\Entity\Order\Order;
use App\Order\Domain\Entity\Payment\Payment;
use App\Order\Domain\Entity\ShopItem\ShopItem;
use App\Order\Domain\Factory\Order\OrderFactory;
use App\Order\Domain\Factory\Order\PaymentFactory;
use App\Order\Domain\Policy\Order\AddOrderItemPolicy;
use App\Order\Domain\Policy\Order\ChangeOrderDetailsPolicy;
use App\Order\Domain\Policy\Order\OrderCancellationPolicy;
use App\Order\Domain\Policy\Order\OrderCompletionPolicy;
use App\Order\Domain\Policy\Order\OrderPaymentPolicy;
use App\Order\Domain\Policy\Order\OrderSubmissionPolicy;
use App\Order\Domain\Policy\Order\RemoveOrderItemPolicy;
use App\Tests\Order\Domain\Support\Order\FixedIdGenerator;

final class OrderMother
{
    public const string ORDER_ID = '11111111-1111-4111-8111-111111111111';
    public const string PAYMENT_ID = '33333333-3333-4333-8333-333333333333';
    public const string ITEM_ID = '22222222-2222-4222-8222-222222222222';
    public const string SECOND_ITEM_ID = '44444444-4444-4444-8444-444444444444';

    public static function now(): \DateTimeImmutable
    {
        return new \DateTimeImmutable('now', new \DateTimeZone('UTC'));
    }

    public static function later(): \DateTimeImmutable
    {
        return new \DateTimeImmutable('+2 days', new \DateTimeZone('UTC'));
    }

    public static function deliveryTime(): \DateTimeImmutable
    {
        return new \DateTimeImmutable('+1 day', new \DateTimeZone('UTC'));
    }

    public static function email(): Email
    {
        return Email::fromString('customer@example.com');
    }

    public static function address(): StringValue
    {
        return StringValue::fromString('1 Sample Street, Kyiv', 'Delivery address');
    }

    public static function item(
        string $id = self::ITEM_ID,
        int $quantity = 2,
        int $unitPrice = 1000,
    ): ShopItem {
        return new ShopItem(
            UuidIdentifier::fromString($id),
            StringValue::fromString('Book', 'Shop item title'),
            StringValue::fromString('A good book', 'Shop item description', 1000, allowEmpty: true),
            Quantity::fromInt($quantity),
            Money::fromMinorUnits($unitPrice),
        );
    }

    public static function collection(ShopItem ...$items): ShopItemsCollection
    {
        return new ShopItemsCollection($items);
    }

    public static function emptyItems(): ShopItemsCollection
    {
        return self::collection();
    }

    public static function items(int $quantity = 2, int $unitPrice = 1000): ShopItemsCollection
    {
        return self::collection(self::item(quantity: $quantity, unitPrice: $unitPrice));
    }

    public static function factory(): OrderFactory
    {
        return new OrderFactory(new FixedIdGenerator(self::ORDER_ID));
    }

    public static function draft(): Order
    {
        return self::factory()->create(
            self::email(),
            self::address(),
            self::deliveryTime(),
            self::items(),
        );
    }

    public static function draftWithItems(ShopItemsCollection $items): Order
    {
        return self::factory()->create(
            self::email(),
            self::address(),
            self::deliveryTime(),
            $items,
        );
    }

    public static function draftWithReleasedEvents(): Order
    {
        $order = self::draft();
        $order->releaseDomainEvents();

        return $order;
    }

    public static function submissionPolicy(): OrderSubmissionPolicy
    {
        return new OrderSubmissionPolicy();
    }

    public static function addItemPolicy(): AddOrderItemPolicy
    {
        return new AddOrderItemPolicy();
    }

    public static function removeItemPolicy(): RemoveOrderItemPolicy
    {
        return new RemoveOrderItemPolicy();
    }

    public static function changeDetailsPolicy(): ChangeOrderDetailsPolicy
    {
        return new ChangeOrderDetailsPolicy();
    }

    public static function paymentPolicy(): OrderPaymentPolicy
    {
        return new OrderPaymentPolicy();
    }

    public static function completionPolicy(): OrderCompletionPolicy
    {
        return new OrderCompletionPolicy();
    }

    public static function submitted(): Order
    {
        $order = self::draftWithReleasedEvents();
        $order->submit(self::submissionPolicy());
        $order->releaseDomainEvents();

        return $order;
    }

    public static function payment(int $amount = 2000): Payment
    {
        return (new PaymentFactory(new FixedIdGenerator(self::PAYMENT_ID)))
            ->create(Money::fromMinorUnits($amount));
    }

    public static function paid(): Order
    {
        $order = self::submitted();
        $order->markPaid(self::paymentPolicy(), self::payment());
        $order->releaseDomainEvents();

        return $order;
    }

    public static function paidWithPastDelivery(): Order
    {
        $order = self::paid();

        $createdAt = new \ReflectionProperty(Order::class, 'createdAt');
        $createdAt->setRawValue($order, new \DateTimeImmutable('-2 days', new \DateTimeZone('UTC')));

        $deliveryTime = new \ReflectionProperty(Order::class, 'deliveryTime');
        $deliveryTime->setRawValue($order, new \DateTimeImmutable('-1 day', new \DateTimeZone('UTC')));

        return $order;
    }

    public static function completed(): Order
    {
        $order = self::paidWithPastDelivery();
        $order->complete(self::completionPolicy());
        $order->releaseDomainEvents();

        return $order;
    }

    public static function canceled(): Order
    {
        $order = self::draftWithReleasedEvents();
        $order->cancel(
            new OrderCancellationPolicy(),
            StringValue::fromString('Customer changed their mind.', 'Cancellation reason'),
        );
        $order->releaseDomainEvents();

        return $order;
    }
}
