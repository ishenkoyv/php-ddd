<?php

declare(strict_types=1);

namespace App\Common\Domain\ValueObject;

use App\Common\Domain\Exception\InvalidArgumentException;

final readonly class StringValue
{
    private function __construct(
        public string $value,
        private string $fieldName,
        private int $maxLength,
        private bool $allowEmpty,
    ) {
    }

    public static function fromString(
        string $value,
        string $fieldName = 'Value',
        int $maxLength = 255,
        bool $allowEmpty = false,
    ): self {
        $value = trim($value);

        if ($value === '' && !$allowEmpty) {
            throw new InvalidArgumentException(sprintf('%s is required.', $fieldName));
        }

        if (mb_strlen($value) > $maxLength) {
            throw new InvalidArgumentException(sprintf('%s is too long.', $fieldName));
        }

        return new self($value, $fieldName, $maxLength, $allowEmpty);
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function withValue(string $value): self
    {
        return self::fromString($value, $this->fieldName, $this->maxLength, $this->allowEmpty);
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
