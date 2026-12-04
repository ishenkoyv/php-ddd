<?php

declare(strict_types=1);

namespace App\Common\Domain\Exception;

final class SpecificationException extends AbstractDomainException implements DomainValidationExceptionInterface
{
    /** @var list<string> */
    private array $violations;

    /** @param list<string> $violations */
    public function __construct(array $violations, string $message = 'Specification is not satisfied')
    {
        $this->violations = $violations;

        parent::__construct(
            $this->violations === []
                ? $message.'.'
                : $message.': '.implode(' ', $this->violations),
        );
    }

    /** @return list<string> */
    public function violations(): array
    {
        return $this->violations;
    }
}
