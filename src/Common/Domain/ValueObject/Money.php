<?php

declare(strict_types=1);

namespace App\Common\Domain\ValueObject;

use App\Common\Domain\Exception\InvalidArgumentException;

final readonly class Money
{
    private function __construct(
        public int $minorUnits,
        public Currency $currency,
    ) {
    }

    public static function fromMinorUnits(int $minorUnits, Currency $currency = Currency::USD): self
    {
        if ($minorUnits < 0) {
            throw new InvalidArgumentException('Money amount cannot be negative.');
        }

        return new self($minorUnits, $currency);
    }

    public static function zero(Currency $currency = Currency::USD): self
    {
        return self::fromMinorUnits(0, $currency);
    }

    public function add(self $other): self
    {
        $this->assertSameCurrency($other);

        return new self($this->minorUnits + $other->minorUnits, $this->currency);
    }

    public function multiply(Quantity $quantity): self
    {
        return new self($this->minorUnits * $quantity->value, $this->currency);
    }

    public function isZero(): bool
    {
        return $this->minorUnits === 0;
    }

    public function isPositive(): bool
    {
        return $this->minorUnits > 0;
    }

    public function equals(self $other): bool
    {
        return $this->minorUnits === $other->minorUnits
            && $this->currency->equals($other->currency);
    }

    public function withMinorUnits(int $minorUnits): self
    {
        return self::fromMinorUnits($minorUnits, $this->currency);
    }

    public function format(): string
    {
        $units = intdiv($this->minorUnits, 100);
        $cents = $this->minorUnits % 100;

        return sprintf('%s %d.%02d', $this->currency->value, $units, $cents);
    }

    private function assertSameCurrency(self $other): void
    {
        if (!$this->currency->equals($other->currency)) {
            throw new InvalidArgumentException(sprintf(
                'Cannot combine %s and %s money values.',
                $this->currency->value,
                $other->currency->value,
            ));
        }
    }
}
