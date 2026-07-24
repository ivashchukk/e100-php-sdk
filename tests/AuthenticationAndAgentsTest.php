<?php

declare(strict_types=1);

namespace E100\Sdk\Tests;

use E100\Sdk\Config\ClientConfig;
use E100\Sdk\DTO\Agents\AgentTransactionsRequest;
use E100\Sdk\DTO\Agents\UpdateAgentLimitRequest;
use E100\Sdk\DTO\Authentication\AuthenticationRequest;
use E100\Sdk\E100Client;
use E100\Sdk\Tests\Support\FakeClient;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

final class AuthenticationAndAgentsTest extends TestCase
{
    public function testAuthenticationAndImmutableTokenFlow(): void
    {
        $http = new FakeClient(new Response(200, [], json_encode([
            'data' => self::authenticationData('A'),
        ], JSON_THROW_ON_ERROR)));

        $client = E100Client::create(httpClient: $http);
        $result = $client->authentication()->authenticate(new AuthenticationRequest('user1', 'password'));

        self::assertSame('secret-token', $result->accessToken);
        self::assertSame(2, $result->groupId);
        self::assertSame('A', $result->tariff);
        self::assertNull($result->referenceNumber);
        self::assertSame('/token', $http->lastRequest()->getUri()->getPath());
        self::assertFalse($http->lastRequest()->hasHeader('access-token'));
        self::assertSame('[REDACTED]', $result->__debugInfo()['accessToken']);
    }

    public function testAuthenticationAllowsNullTariff(): void
    {
        $http = new FakeClient(new Response(200, [], json_encode([
            'data' => self::authenticationData(null),
        ], JSON_THROW_ON_ERROR)));

        $result = E100Client::create(httpClient: $http)
            ->authentication()
            ->authenticate(new AuthenticationRequest('user1', 'password'));

        self::assertNull($result->tariff);
    }

    public function testAllAgentEndpointsAndDocumentedTypeInconsistencies(): void
    {
        $gzip = gzencode('[{"client_id":"19-42","card_number":"7005230000719422465","date":"2016-05-02T11:53:53+00:00","station_id":"BE71","auto_number":"TRUCK","service_nt":27,"quantity":0.43,"price":1.123,"currency":"EUR","receipt_number":"110","exposed":true,"removed":false,"row_version":"AAAAAAACnnQ="}]');
        self::assertIsString($gzip);
        $http = new FakeClient(
            new Response(200, [], '{"currency":"EUR","sum":-5685.95}'),
            new Response(200, ['Content-Encoding' => 'gzip'], $gzip),
            new Response(200, [], '{"LimitDeny":1000}'),
            new Response(204),
        );
        $client = E100Client::create(new ClientConfig(accessToken: 'token'), $http);

        $balance = $client->agents()->balance('19/42');
        $transactions = $client->agents()->transactions(new AgentTransactionsRequest('AAAAAFqcZ6A='));
        $limit = $client->agents()->limit('19-42');
        $client->agents()->updateLimit('19-42', new UpdateAgentLimitRequest(1200));

        self::assertSame('EUR', $balance->currency);
        self::assertSame(-5685.95, $balance->sum);
        self::assertSame(27, $transactions[0]->serviceId);
        self::assertSame('AAAAAAACnnQ=', $transactions[0]->rowVersion);
        self::assertSame(1000.0, $limit->credit);
        self::assertSame('/agents/19%2F42/balance', $http->requests[0]->getUri()->getPath());
        self::assertSame('token', $http->requests[0]->getHeaderLine('access-token'));
        self::assertSame('PUT', $http->lastRequest()->getMethod());
        self::assertSame(['credit' => 1200.0], json_decode((string) $http->lastRequest()->getBody(), true, 512, JSON_THROW_ON_ERROR));
    }

    /** @return array<string, mixed> */
    private static function authenticationData(?string $tariff): array
    {
        return [
            'access_token' => 'secret-token',
            'expires_in' => 32400,
            'refresh_token' => 'refresh-secret',
            'user_id' => 'epk',
            'code' => '19-42',
            'tarif' => $tariff,
            'country' => 'pl',
            'fullname' => 'EPK',
            'group_id' => '2',
            'defcur' => 'EUR',
            'client_type' => '1',
            'REFNumber' => null,
        ];
    }
}
