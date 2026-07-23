<?php

declare(strict_types=1);

namespace E100\Sdk\DTO\Agents;

use E100\Sdk\Internal\Hydrator;

final readonly class AgentBalance
{
    public function __construct(public string $currency, public float $sum) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(Hydrator::string($data, 'currency'), Hydrator::float($data, 'sum'));
    }
}
