<?php

declare(strict_types=1);

namespace App\Common\Domain\Exception;

final class InvalidArgumentException extends AbstractDomainException implements DomainValidationExceptionInterface
{
}
