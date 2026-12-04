<?php

declare(strict_types=1);

namespace App\Tests\Order\Domain\Support\Order;

use App\Order\Domain\Port\Spi\Order\IdGeneratorInterface;

final class SequenceIdGenerator implements IdGeneratorInterface
{
    private int $next = 1;

    public function generate(): string
    {
        return sprintf('00000000-0000-4000-8000-%012d', $this->next++);
    }
}
