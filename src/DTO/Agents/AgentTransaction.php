<?php

declare(strict_types=1);

namespace E100\Sdk\DTO\Agents;

use DateTimeImmutable;
use E100\Sdk\Internal\Hydrator;

final readonly class AgentTransaction
{
    public function __construct(
        public string $clientId,
        public string $cardNumber,
        public DateTimeImmutable $date,
        public string $stationId,
        public string $autoNumber,
        public int $serviceId,
        public float $quantity,
        public float $price,
        public string $currency,
        public string $receiptNumber,
        public bool $exposed,
        public bool $removed,
        public string $rowVersion,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            Hydrator::string($data, 'client_id'),
            Hydrator::string($data, 'card_number'),
            Hydrator::dateTime($data, 'date'),
            Hydrator::string($data, 'station_id'),
            Hydrator::string($data, 'auto_number'),
            Hydrator::int($data, 'service_nt'),
            Hydrator::float($data, 'quantity'),
            Hydrator::float($data, 'price'),
            Hydrator::string($data, 'currency'),
            Hydrator::string($data, 'receipt_number'),
            Hydrator::bool($data, 'exposed'),
            Hydrator::bool($data, 'removed'),
            Hydrator::string($data, 'row_version'),
        );
    }
}
