<?php

declare(strict_types=1);

namespace E100\Sdk\Tests;

use DateTimeImmutable;
use E100\Sdk\Config\ClientConfig;
use E100\Sdk\DTO\Cards\BlockCardRequest;
use E100\Sdk\DTO\Stations\StationDetailsRequest;
use E100\Sdk\DTO\Stations\StationPricesRequest;
use E100\Sdk\E100Client;
use E100\Sdk\Enum\Language;
use E100\Sdk\Tests\Support\FakeClient;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

final class CardsAndStationsTest extends TestCase
{
    public function testCardsEndpoints(): void
    {
        $http = new FakeClient(
            new Response(204),
            new Response(200, [], '{"auto":"5E78381","embossed":true,"status":"Active"}'),
        );
        $client = E100Client::create(new ClientConfig(accessToken: 'token'), $http);

        $client->cards()->block(new BlockCardRequest('819420575'));
        $card = $client->cards()->info('7005230000719422465', Language::Ukrainian);

        self::assertSame('5E78381', $card->autoNumber);
        self::assertTrue($card->embossed);
        self::assertSame('/cards/stop-lists/block', $http->requests[0]->getUri()->getPath());
        self::assertSame('uk', $http->lastRequest()->getHeaderLine('Accept-Language'));
    }

    public function testAllStationEndpoints(): void
    {
        $http = new FakeClient(
            new Response(200, [], '[{"id":1,"title":"Kreking-Prof"}]'),
            new Response(200, [], '[{"id":2,"name":"Discount +"}]'),
            new Response(200, [], json_encode([
                'page_number' => 1,
                'page_size' => 20,
                'total_pages' => 1,
                'total_items' => 1,
                'items' => [[
                    'station' => 'PL764',
                    'longitude' => 21.1,
                    'latitude' => 52.2,
                    'brand_id' => 480,
                    'brand' => 'E100',
                    'address' => 'Warsaw',
                    'status' => 1,
                    'category_id' => 2,
                    'category' => 'Discount +',
                ]],
            ], JSON_THROW_ON_ERROR)),
            new Response(200, [], json_encode([
                'PL764' => [[
                    'serviceNt' => 27,
                    'serviceNtTitle' => 'Petrol 95',
                    'priceClient' => 0.7821,
                    'currencyClient' => 'EUR',
                    'datePriceUpdate' => '2019-12-24T19:00:27',
                ]],
            ], JSON_THROW_ON_ERROR)),
        );
        $client = E100Client::create(new ClientConfig(accessToken: 'token'), $http);

        self::assertSame('Kreking-Prof', $client->stations()->brands()[0]->title);
        self::assertSame('Discount +', $client->stations()->categories(Language::Polish)[0]->name);
        $page = $client->stations()->details(new StationDetailsRequest(
            pageNumber: 1,
            countries: ['PL'],
            brandIds: [480],
            categoryIds: [2],
        ));
        $prices = $client->stations()->prices(new StationPricesRequest(
            ['PL764'],
            new DateTimeImmutable('2023-02-03T09:01:01.423+03:00'),
        ));

        self::assertSame('PL764', $page->items[0]->id);
        self::assertSame(27, $prices->forStation('PL764')[0]->serviceId);
        self::assertSame([], $prices->forStation('missing'));
        self::assertSame('pl', $http->requests[1]->getHeaderLine('Accept-Language'));
        self::assertSame('from=2023-02-03T09%3A01%3A01.423%2B03%3A00', $http->lastRequest()->getUri()->getQuery());
        self::assertSame(['PL764'], json_decode((string) $http->lastRequest()->getBody(), true, 512, JSON_THROW_ON_ERROR));
    }
}
