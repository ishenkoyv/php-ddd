<?php

declare(strict_types=1);

namespace App\Common\Domain\Identity;

interface IdentifierInterface
{
    public function value(): string;
}
