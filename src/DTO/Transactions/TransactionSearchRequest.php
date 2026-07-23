<?php

declare(strict_types=1);

namespace E100\Sdk\DTO\Transactions;

use DateTimeImmutable;
use E100\Sdk\Enum\Language;
use E100\Sdk\Exception\ValidationException;
use E100\Sdk\Internal\Assert;

final readonly class TransactionSearchRequest
{
    /**
     * @param list<string> $regions
     * @param list<int> $services
     * @param list<string> $cards
     * @param list<string> $autoNumbers
     * @param list<string> $stations
     */
    public function __construct(
        public int $pageNumber = 1,
        public int $pageSize = 100,
        public Language $language = Language::English,
        public ?DateTimeImmutable $from = null,
        public ?DateTimeImmutable $to = null,
        public array $regions = [],
        public array $services = [],
        public array $cards = [],
        public array $autoNumbers = [],
        public array $stations = [],
        public ?bool $exposed = null,
        public ?int $delayHours = null,
    ) {
        Assert::range($this->pageNumber, 1, PHP_INT_MAX, 'pageNumber');
        Assert::range($this->pageSize, 1, 2000, 'pageSize');
        Assert::listOf($this->regions, 'string', 'regions');
        Assert::listOf($this->services, 'int', 'services');
        Assert::listOf($this->cards, 'string', 'cards');
        Assert::listOf($this->autoNumbers, 'string', 'autoNumbers');
        Assert::listOf($this->stations, 'string', 'stations');

        if (!$this->language->isCoreLanguage()) {
            throw new ValidationException('Transaction searches support only English, Polish, and Russian.');
        }

        if (null !== $this->from && null !== $this->to) {
            if ($this->to <= $this->from) {
                throw new ValidationException('to must be later than from.');
            }
            if ($this->to > $this->from->modify('+3 months')) {
                throw new ValidationException('The transaction date range cannot exceed three months.');
            }
        }

        if (null !== $this->delayHours && $this->delayHours < 0) {
            throw new ValidationException('delayHours cannot be negative.');
        }
    }

    /** @return array<string, int|string|bool|list<int>|list<string>> */
    public function toArray(): array
    {
        $data = [
            'page_number' => $this->pageNumber,
            'page_size' => $this->pageSize,
            'lang' => $this->language->value,
            'regions' => $this->regions,
            'services' => $this->services,
            'cards' => $this->cards,
            'auto_numbers' => $this->autoNumbers,
            'stations' => $this->stations,
        ];

        if (null !== $this->from) {
            $data['from'] = $this->from->format('Y-m-d\TH:i:sP');
        }
        if (null !== $this->to) {
            $data['to'] = $this->to->format('Y-m-d\TH:i:sP');
        }
        if (null !== $this->exposed) {
            $data['exposed'] = $this->exposed;
        }
        if (null !== $this->delayHours) {
            $data['delay_hours'] = $this->delayHours;
        }

        return $data;
    }
}
