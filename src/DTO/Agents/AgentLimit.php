<?php

declare(strict_types=1);

namespace E100\Sdk\DTO\Agents;

use E100\Sdk\Internal\Hydrator;

final readonly class AgentLimit
{
    public function __construct(public float $credit) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(Hydrator::float($data, 'LimitDeny'));
    }
}
