<?php

declare(strict_types=1);

namespace App\Order\Domain\ValueObject\Order;

enum OrderStatus: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case Paid = 'paid';
    case Completed = 'completed';
    case Canceled = 'canceled';

    public function canTransitionTo(self $target): bool
    {
        return match ($this) {
            self::Draft => in_array($target, [self::Submitted, self::Canceled], true),
            self::Submitted => in_array($target, [self::Paid, self::Canceled], true),
            self::Paid => in_array($target, [self::Completed, self::Canceled], true),
            self::Completed, self::Canceled => false,
        };
    }

    public function isDraft(): bool
    {
        return $this === self::Draft;
    }

    public function isSubmitted(): bool
    {
        return match ($this) {
            self::Submitted, self::Paid, self::Completed => true,
            self::Draft, self::Canceled => false,
        };
    }

    public function isAwaitingPayment(): bool
    {
        return $this === self::Submitted;
    }

    public function isPaid(): bool
    {
        return $this === self::Paid;
    }

    public function isCompleted(): bool
    {
        return $this === self::Completed;
    }

    public function isCanceled(): bool
    {
        return $this === self::Canceled;
    }

    public function isTerminal(): bool
    {
        return $this === self::Completed || $this === self::Canceled;
    }

    public function isOneOf(self ...$statuses): bool
    {
        return in_array($this, $statuses, true);
    }

    public function equals(self $other): bool
    {
        return $this === $other;
    }
}
