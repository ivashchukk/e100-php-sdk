<?php

declare(strict_types=1);

namespace E100\Sdk\DTO\Transactions;

use DateTimeImmutable;
use E100\Sdk\Internal\Hydrator;

final readonly class Transaction
{
    public function __construct(
        public ?string $id,
        public ?DateTimeImmutable $insertedAt,
        public bool $confirmed,
        public ?string $autoNumber,
        public ?string $cardNumber,
        public ?int $cardShortNumber,
        public ?int $ticket,
        public string $currency,
        public DateTimeImmutable $date,
        public ?string $cardDriver,
        public ?float $excise,
        public bool $exposed,
        public ?DateTimeImmutable $invoiceDate,
        public ?int $invoiceId,
        public float $price,
        public float $volume,
        public int $serviceId,
        public string $serviceName,
        public string $stationId,
        public int $category,
        public ?string $address,
        public ?string $brand,
        public float $sum,
        public ?string $driver,
        public ?float $discount,
        public ?float $discountPercentage,
        public ?float $amountWithoutDiscount,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            Hydrator::string($data, 'UnID', true),
            Hydrator::dateTime($data, 'datetime_insert', true),
            Hydrator::bool($data, 'confirmed'),
            Hydrator::string($data, 'auto', true),
            Hydrator::string($data, 'card', true),
            Hydrator::int($data, 'card_shortname', true),
            Hydrator::int($data, 'ticket', true),
            Hydrator::string($data, 'currency'),
            Hydrator::dateTime($data, 'date'),
            Hydrator::string($data, 'card_driver', true),
            Hydrator::float($data, 'excise', true),
            Hydrator::bool($data, 'exposed'),
            Hydrator::dateTime($data, 'invoice_date', true),
            Hydrator::int($data, 'invoice_id', true),
            Hydrator::float($data, 'price'),
            Hydrator::float($data, 'volume'),
            Hydrator::int($data, 'service_id'),
            Hydrator::string($data, 'service_name'),
            Hydrator::string($data, 'station_id'),
            Hydrator::int($data, 'category'),
            Hydrator::string($data, 'address', true),
            Hydrator::string($data, 'brand', true),
            Hydrator::float($data, 'sum'),
            Hydrator::string($data, 'driver', true),
            Hydrator::float($data, 'discount', true),
            Hydrator::float($data, 'discount_percentage', true),
            Hydrator::float($data, 'amount_without_discount', true),
        );
    }
}
