<?php

declare(strict_types=1);

namespace App\Common\Domain\ValueObject;

enum Currency: string
{
    case USD = 'USD';
    case EUR = 'EUR';

    public function equals(self $other): bool
    {
        return $this === $other;
    }
}
