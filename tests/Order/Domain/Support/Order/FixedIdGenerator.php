<?php

declare(strict_types=1);

namespace App\Tests\Order\Domain\Support\Order;

use App\Order\Domain\Port\Spi\Order\IdGeneratorInterface;

final readonly class FixedIdGenerator implements IdGeneratorInterface
{
    public function __construct(private string $id)
    {
    }

    public function generate(): string
    {
        return $this->id;
    }
}
