<?php

declare(strict_types=1);

namespace E100\Sdk\DTO\Cards;

use E100\Sdk\Internal\Hydrator;

final readonly class CardInfo
{
    public function __construct(public string $autoNumber, public bool $embossed, public string $status) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            Hydrator::string($data, 'auto'),
            Hydrator::bool($data, 'embossed'),
            Hydrator::string($data, 'status'),
        );
    }
}
