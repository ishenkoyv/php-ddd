<?php

declare(strict_types=1);

namespace App\Common\Domain\Exception;

abstract class AbstractDomainException extends \DomainException implements DomainExceptionInterface
{
}
