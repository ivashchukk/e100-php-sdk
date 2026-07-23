<?php

declare(strict_types=1);

namespace E100\Sdk\Tests;

use E100\Sdk\Config\ClientConfig;
use E100\Sdk\E100Client;
use E100\Sdk\Exception\AuthenticationException;
use E100\Sdk\Exception\BadRequestException;
use E100\Sdk\Exception\MissingAccessTokenException;
use E100\Sdk\Exception\NotFoundException;
use E100\Sdk\Exception\RateLimitException;
use E100\Sdk\Exception\ServerException;
use E100\Sdk\Exception\TransportException;
use E100\Sdk\Exception\UnexpectedResponseException;
use E100\Sdk\Tests\Support\FakeClient;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientExceptionInterface;

final class ErrorHandlingTest extends TestCase
{
    /** @return iterable<string, array{int, class-string<\Throwable>}> */
    public static function errorStatuses(): iterable
    {
        yield 'bad request' => [400, BadRequestException::class];
        yield 'unauthorized' => [401, AuthenticationException::class];
        yield 'not found' => [404, NotFoundException::class];
        yield 'rate limit' => [429, RateLimitException::class];
        yield 'server error' => [500, ServerException::class];
    }

    /** @param class-string<\Throwable> $exceptionClass */
    #[DataProvider('errorStatuses')]
    public function testStatusCodeMapping(int $status, string $exceptionClass): void
    {
        $headers = 429 === $status ? ['Retry-After' => '15'] : [];
        $http = new FakeClient(new Response($status, $headers, '{"message":"API failure"}'));
        $client = E100Client::create(new ClientConfig(accessToken: 'token'), $http);

        try {
            $client->stations()->brands();
            self::fail('Expected an API exception.');
        } catch (\Throwable $exception) {
            self::assertInstanceOf($exceptionClass, $exception);
            self::assertSame('API failure', $exception->getMessage());
            if ($exception instanceof RateLimitException) {
                self::assertSame(15, $exception->retryAfterSeconds());
            }
        }
    }

    public function testNestedAuthenticationErrorMessage(): void
    {
        $http = new FakeClient(new Response(401, [], '{"data":{"error":"invalid_grant","error_description":"Invalid credentials"}}'));
        $client = E100Client::create(new ClientConfig(accessToken: 'token'), $http);

        $this->expectExceptionMessage('Invalid credentials');
        $client->stations()->brands();
    }

    public function testMalformedJsonIsRejected(): void
    {
        $http = new FakeClient(new Response(200, [], '{not-json'));
        $client = E100Client::create(new ClientConfig(accessToken: 'token'), $http);

        $this->expectException(UnexpectedResponseException::class);
        $client->stations()->brands();
    }

    public function testMissingTokenFailsBeforeTransport(): void
    {
        $http = new FakeClient();
        $client = E100Client::create(httpClient: $http);

        $this->expectException(MissingAccessTokenException::class);
        $client->stations()->brands();
    }

    public function testPsrTransportErrorsAreWrapped(): void
    {
        $failure = new class ('network unavailable') extends \RuntimeException implements ClientExceptionInterface {};
        $http = new FakeClient($failure);
        $client = E100Client::create(new ClientConfig(accessToken: 'token'), $http);

        $this->expectException(TransportException::class);
        $client->stations()->brands();
    }
}
