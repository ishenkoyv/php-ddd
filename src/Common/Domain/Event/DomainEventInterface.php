<?php

declare(strict_types=1);

namespace App\Common\Domain\Event;

use App\Common\Domain\Identity\IdentifierInterface;

interface DomainEventInterface
{
    public function aggregateId(): IdentifierInterface;

    public function occurredAt(): \DateTimeImmutable;

    public function eventName(): string;
}
