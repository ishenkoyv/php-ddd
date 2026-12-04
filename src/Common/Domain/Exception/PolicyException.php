<?php

declare(strict_types=1);

namespace App\Common\Domain\Exception;

final class PolicyException extends AbstractDomainException implements DomainValidationExceptionInterface
{
    /** @var list<string> */
    private array $violations;

    /** @param list<string> $violations */
    public function __construct(array $violations, string $message = 'Policy denied the operation')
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
