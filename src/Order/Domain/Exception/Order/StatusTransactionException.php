<?php

declare(strict_types=1);

namespace App\Order\Domain\Exception\Order;

use App\Common\Domain\Exception\AbstractDomainException;
use App\Common\Domain\Exception\DomainValidationExceptionInterface;

final class StatusTransactionException extends AbstractDomainException implements DomainValidationExceptionInterface
{
}
