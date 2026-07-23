<?php

declare(strict_types=1);

namespace E100\Sdk\DTO\Stations;

use E100\Sdk\Internal\Hydrator;

final readonly class StationCategory
{
    public function __construct(public int $id, public string $name) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(Hydrator::int($data, 'id'), Hydrator::string($data, 'name'));
    }
}
