<?php

declare(strict_types=1);

namespace E100\Sdk\DTO\Stations;

use E100\Sdk\Internal\Hydrator;

final readonly class StationPriceCollection
{
    /** @param array<string, list<StationPrice>> $pricesByStation */
    public function __construct(private array $pricesByStation) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        $prices = [];
        foreach ($data as $stationId => $items) {
            $prices[$stationId] = array_map(
                static fn(mixed $item): StationPrice => StationPrice::fromArray(Hydrator::object($item, 'station price')),
                Hydrator::list($items, sprintf('prices for station %s', $stationId)),
            );
        }

        return new self($prices);
    }

    /** @return list<StationPrice> */
    public function forStation(string $stationId): array
    {
        return $this->pricesByStation[$stationId] ?? [];
    }

    /** @return array<string, list<StationPrice>> */
    public function all(): array
    {
        return $this->pricesByStation;
    }
}
