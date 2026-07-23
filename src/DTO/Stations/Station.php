<?php

declare(strict_types=1);

namespace E100\Sdk\DTO\Stations;

use E100\Sdk\Internal\Hydrator;

final readonly class Station
{
    public function __construct(
        public string $id,
        public float $longitude,
        public float $latitude,
        public int $brandId,
        public string $brand,
        public string $address,
        public int $status,
        public int $categoryId,
        public string $category,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            Hydrator::string($data, 'station'),
            Hydrator::float($data, 'longitude'),
            Hydrator::float($data, 'latitude'),
            Hydrator::int($data, 'brand_id'),
            Hydrator::string($data, 'brand'),
            Hydrator::string($data, 'address'),
            Hydrator::int($data, 'status'),
            Hydrator::int($data, 'category_id'),
            Hydrator::string($data, 'category'),
        );
    }
}
