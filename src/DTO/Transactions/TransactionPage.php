<?php

declare(strict_types=1);

namespace E100\Sdk\DTO\Transactions;

use E100\Sdk\Internal\Hydrator;

final readonly class TransactionPage
{
    /** @param list<Transaction> $transactions */
    public function __construct(
        public int $pageNumber,
        public int $pageCount,
        public int $pageSize,
        public int $rowCount,
        public array $transactions,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        $transactions = Hydrator::list($data['transactions'] ?? null, 'transactions');

        return new self(
            Hydrator::int($data, 'page_number'),
            Hydrator::int($data, 'page_count'),
            Hydrator::int($data, 'page_size'),
            Hydrator::int($data, 'row_count'),
            array_map(
                static fn(mixed $item): Transaction => Transaction::fromArray(Hydrator::object($item, 'transaction')),
                $transactions,
            ),
        );
    }
}
