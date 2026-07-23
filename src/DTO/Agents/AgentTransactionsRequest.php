<?php

declare(strict_types=1);

namespace E100\Sdk\DTO\Agents;

use E100\Sdk\Exception\ValidationException;

final readonly class AgentTransactionsRequest
{
    public function __construct(public string $rowVersion)
    {
        if (12 !== strlen($this->rowVersion) || false === base64_decode($this->rowVersion, true)) {
            throw new ValidationException('rowVersion must be a valid 12-character base64 value.');
        }
    }

    /** @return array{RowVersion: string} */
    public function toArray(): array
    {
        return ['RowVersion' => $this->rowVersion];
    }
}
