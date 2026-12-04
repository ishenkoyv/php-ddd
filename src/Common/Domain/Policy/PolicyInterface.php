<?php

declare(strict_types=1);

namespace App\Common\Domain\Policy;

/**
 * Marker contract for stateless domain policies.
 *
 * The subject and context types are defined by the concrete policy interface
 * in the bounded context.
 */
interface PolicyInterface
{
}
