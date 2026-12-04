<?php

declare(strict_types=1);

namespace App\Tests\Common\Domain\Event\Fixture;

use App\Common\Domain\Identity\IdentifierInterface;

final readonly class TestIdentifier implements IdentifierInterface
{
    public function __construct(private string $value)
    {
    }

    public function value(): string
    {
        return $this->value;
    }
}
