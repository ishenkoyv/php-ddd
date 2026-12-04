<?php

declare(strict_types=1);

namespace App\Common\Domain\ValueObject;

use App\Common\Domain\Exception\InvalidArgumentException;

final readonly class Email
{
    private function __construct(public string $value)
    {
    }

    public static function fromString(string $value): self
    {
        $value = trim($value);

        if ($value === '') {
            throw new InvalidArgumentException('Account email is required.');
        }

        if (mb_strlen($value) > 254) {
            throw new InvalidArgumentException('Account email is too long.');
        }

        if (filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException(sprintf('Invalid account email "%s".', $value));
        }

        return new self(mb_strtolower($value));
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function withValue(string $value): self
    {
        return self::fromString($value);
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
