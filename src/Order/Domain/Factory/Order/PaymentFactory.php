<?php

declare(strict_types=1);

namespace App\Order\Domain\Factory\Order;

use App\Common\Domain\Identity\UuidIdentifier;
use App\Common\Domain\ValueObject\Money;
use App\Order\Domain\Entity\Payment\Payment;
use App\Order\Domain\Port\Api\Order\Factory\PaymentFactoryInterface;
use App\Order\Domain\Port\Spi\Order\IdGeneratorInterface;

final readonly class PaymentFactory implements PaymentFactoryInterface
{
    public function __construct(private IdGeneratorInterface $idGenerator)
    {
    }

    public function create(Money $amount): Payment
    {
        return new Payment(
            UuidIdentifier::fromString($this->idGenerator->generate()),
            $amount,
            new \DateTimeImmutable(),
        );
    }
}
