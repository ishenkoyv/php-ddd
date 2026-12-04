<?php

declare(strict_types=1);

namespace App\Order\Domain\Port\Spi\Order;

use App\Common\Domain\Identity\IdentifierInterface;
use App\Order\Domain\Entity\Order\Order;

interface OrderRepositoryInterface
{
    public function save(Order $order): void;

    public function findById(IdentifierInterface $id): ?Order;
}
