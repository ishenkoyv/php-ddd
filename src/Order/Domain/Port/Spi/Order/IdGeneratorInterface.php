<?php

declare(strict_types=1);

namespace App\Order\Domain\Port\Spi\Order;

interface IdGeneratorInterface
{
    public function generate(): string;
}
