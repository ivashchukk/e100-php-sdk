<?php

declare(strict_types=1);

namespace E100\Sdk\Tests;

use DateTimeImmutable;
use E100\Sdk\Config\ClientConfig;
use E100\Sdk\DTO\Transactions\TransactionSearchRequest;
use E100\Sdk\E100Client;
use E100\Sdk\Enum\Language;
use E100\Sdk\Tests\Support\FakeClient;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

final class TransactionsTest extends TestCase
{
    public function testTransactionSearchHydratesDocumentedMixedTypesAndLiveNulls(): void
    {
        $payload = [
            'page_number' => 1,
            'page_count' => 1,
            'page_size' => 2,
            'row_count' => 2,
            'transactions' => [[
                'UnID' => '012345689',
                'datetime_insert' => '2025-03-12T07:04:33',
                'confirmed' => true,
                'auto' => 'TRUCK',
                'card' => '700523000712345678',
                'card_shortname' => 12345678,
                'ticket' => '0',
                'currency' => 'EUR',
                'date' => '2025-03-01T00:00:00+00:00',
                'card_driver' => '2025-02',
                'excise' => 0,
                'exposed' => true,
                'invoice_date' => '2025-03-15T00:00:00',
                'invoice_id' => '1',
                'price' => 23.0118,
                'volume' => 1,
                'service_id' => 584,
                'service_name' => 'Sub. fee E-BOX',
                'station_id' => 'DEFT4E6',
                'category' => 1,
                'address' => null,
                'brand' => null,
                'sum' => 23.01,
                'driver' => 'Driver',
                'discount' => 0,
                'discount_percentage' => 0,
                'amount_without_discount' => 23.01,
            ], [
                'UnID' => null,
                'datetime_insert' => null,
                'confirmed' => true,
                'auto' => null,
                'card' => null,
                'card_shortname' => null,
                'ticket' => null,
                'currency' => 'PLN',
                'date' => '2026-07-15T00:00:00+00:00',
                'card_driver' => null,
                'excise' => null,
                'exposed' => true,
                'invoice_date' => null,
                'invoice_id' => null,
                'price' => 4.4,
                'volume' => 1,
                'service_id' => 1,
                'service_name' => 'Web-service',
                'station_id' => 'ISWEBS',
                'category' => 1,
                'address' => null,
                'brand' => null,
                'sum' => 4.4,
                'driver' => null,
                'discount' => null,
                'discount_percentage' => null,
                'amount_without_discount' => null,
            ]],
        ];
        $http = new FakeClient(new Response(200, [], json_encode($payload, JSON_THROW_ON_ERROR)));
        $client = E100Client::create(new ClientConfig(accessToken: 'token'), $http);

        $page = $client->transactions()->search(new TransactionSearchRequest(
            pageSize: 2,
            language: Language::English,
            from: new DateTimeImmutable('2025-03-01'),
            to: new DateTimeImmutable('2025-03-31'),
            cards: ['700523000712345678'],
            exposed: true,
            delayHours: 0,
        ));

        self::assertSame(2, $page->rowCount);
        self::assertSame(0, $page->transactions[0]->ticket);
        self::assertSame(1, $page->transactions[0]->invoiceId);
        self::assertNull($page->transactions[0]->address);
        self::assertNull($page->transactions[0]->brand);
        self::assertNull($page->transactions[1]->id);
        self::assertNull($page->transactions[1]->insertedAt);
        self::assertNull($page->transactions[1]->cardNumber);
        self::assertNull($page->transactions[1]->cardShortNumber);
        self::assertNull($page->transactions[1]->ticket);
        self::assertNull($page->transactions[1]->excise);
        self::assertNull($page->transactions[1]->discount);
        self::assertNull($page->transactions[1]->discountPercentage);
        self::assertNull($page->transactions[1]->amountWithoutDiscount);
        self::assertSame('/transactions', $http->lastRequest()->getUri()->getPath());
        $body = json_decode((string) $http->lastRequest()->getBody(), true, 512, JSON_THROW_ON_ERROR);
        self::assertIsArray($body);
        self::assertSame('2025-03-01T00:00:00+00:00', $body['from']);
        self::assertTrue($body['exposed']);
        self::assertSame(0, $body['delay_hours']);
    }
}
