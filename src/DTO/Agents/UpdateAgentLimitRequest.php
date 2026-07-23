<?php

declare(strict_types=1);

namespace E100\Sdk\DTO\Agents;

final readonly class UpdateAgentLimitRequest
{
    public function __construct(public float $credit) {}

    /** @return array{credit: float} */
    public function toArray(): array
    {
        return ['credit' => $this->credit];
    }
}
