<?php

declare(strict_types=1);

namespace E100\Sdk\DTO\Stations;

use E100\Sdk\Exception\ValidationException;
use E100\Sdk\Internal\Assert;

final readonly class StationDetailsRequest
{
    /**
     * @param list<string> $stations
     * @param list<string> $countries
     * @param list<int> $brandIds
     * @param list<int> $categoryIds
     */
    public function __construct(
        public ?int $pageNumber = null,
        public array $stations = [],
        public array $countries = [],
        public array $brandIds = [],
        public array $categoryIds = [],
    ) {
        if (null !== $this->pageNumber && $this->pageNumber < 1) {
            throw new ValidationException('pageNumber must be at least 1.');
        }

        Assert::listOf($this->stations, 'string', 'stations');
        Assert::listOf($this->countries, 'string', 'countries');
        Assert::listOf($this->brandIds, 'int', 'brandIds');
        Assert::listOf($this->categoryIds, 'int', 'categoryIds');
    }

    /** @return array<string, int|list<int>|list<string>> */
    public function toArray(): array
    {
        $data = [];
        if (null !== $this->pageNumber) {
            $data['page_number'] = $this->pageNumber;
        }
        if ([] !== $this->stations) {
            $data['stations'] = $this->stations;
        }
        if ([] !== $this->countries) {
            $data['countries'] = $this->countries;
        }
        if ([] !== $this->brandIds) {
            $data['brand_ids'] = $this->brandIds;
        }
        if ([] !== $this->categoryIds) {
            $data['category_ids'] = $this->categoryIds;
        }

        return $data;
    }
}
