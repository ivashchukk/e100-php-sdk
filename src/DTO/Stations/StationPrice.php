<?php

declare(strict_types=1);

namespace E100\Sdk\DTO\Stations;

use DateTimeImmutable;
use E100\Sdk\Internal\Hydrator;

final readonly class StationPrice
{
    public function __construct(
        public int $serviceId,
        public string $serviceTitle,
        public float $clientPrice,
        public string $clientCurrency,
        public DateTimeImmutable $updatedAt,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            Hydrator::int($data, 'serviceNt'),
            Hydrator::string($data, 'serviceNtTitle'),
            Hydrator::float($data, 'priceClient'),
            Hydrator::string($data, 'currencyClient'),
            Hydrator::dateTime($data, 'datePriceUpdate'),
        );
    }
}
