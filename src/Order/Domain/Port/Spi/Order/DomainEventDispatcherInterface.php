<?php

declare(strict_types=1);

namespace App\Order\Domain\Port\Spi\Order;

use App\Common\Domain\Event\DomainEventInterface;

interface DomainEventDispatcherInterface
{
    public function dispatch(DomainEventInterface ...$events): void;
}
