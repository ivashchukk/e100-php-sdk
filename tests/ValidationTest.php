<?php

declare(strict_types=1);

namespace E100\Sdk\Tests;

use DateTimeImmutable;
use E100\Sdk\DTO\Agents\AgentTransactionsRequest;
use E100\Sdk\DTO\Stations\StationPricesRequest;
use E100\Sdk\DTO\Transactions\TransactionSearchRequest;
use E100\Sdk\Enum\Language;
use E100\Sdk\Exception\ValidationException;
use PHPUnit\Framework\TestCase;

final class ValidationTest extends TestCase
{
    public function testAgentRowVersionMustBeValidBase64(): void
    {
        $this->expectException(ValidationException::class);
        new AgentTransactionsRequest('invalid');
    }

    public function testStationPricesAllowAtMostOneHundredStations(): void
    {
        $this->expectException(ValidationException::class);
        new StationPricesRequest(array_fill(0, 101, 'PL764'));
    }

    public function testTransactionRangeCannotExceedThreeMonths(): void
    {
        $this->expectException(ValidationException::class);
        new TransactionSearchRequest(
            from: new DateTimeImmutable('2025-01-01'),
            to: new DateTimeImmutable('2025-04-02'),
        );
    }

    public function testTransactionLanguageIsLimitedToDocumentedValues(): void
    {
        $this->expectException(ValidationException::class);
        new TransactionSearchRequest(language: Language::Ukrainian);
    }
}
