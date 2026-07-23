<?php

declare(strict_types=1);

namespace E100\Sdk\DTO\Stations;

use E100\Sdk\Internal\Hydrator;

final readonly class StationDetailsPage
{
    /** @param list<Station> $items */
    public function __construct(
        public int $pageNumber,
        public int $pageSize,
        public int $totalPages,
        public int $totalItems,
        public array $items,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        $items = Hydrator::list($data['items'] ?? null, 'station details items');

        return new self(
            Hydrator::int($data, 'page_number'),
            Hydrator::int($data, 'page_size'),
            Hydrator::int($data, 'total_pages'),
            Hydrator::int($data, 'total_items'),
            array_map(
                static fn(mixed $item): Station => Station::fromArray(Hydrator::object($item, 'station')),
                $items,
            ),
        );
    }
}
