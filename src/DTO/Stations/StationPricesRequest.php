<?php

declare(strict_types=1);

namespace E100\Sdk\DTO\Stations;

use DateTimeImmutable;
use E100\Sdk\Exception\ValidationException;
use E100\Sdk\Internal\Assert;

final readonly class StationPricesRequest
{
    /** @param list<string> $stations */
    public function __construct(public array $stations, public ?DateTimeImmutable $from = null)
    {
        Assert::listOf($this->stations, 'string', 'stations');
        if ([] === $this->stations) {
            throw new ValidationException('stations must contain at least one station ID.');
        }
        if (count($this->stations) > 100) {
            throw new ValidationException('stations cannot contain more than 100 station IDs.');
        }
    }

    /** @return list<string> */
    public function body(): array
    {
        return $this->stations;
    }

    /** @return array{from?: string} */
    public function query(): array
    {
        if (null === $this->from) {
            return [];
        }

        return ['from' => $this->from->format('Y-m-d\TH:i:s.vP')];
    }
}
