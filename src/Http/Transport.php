<?php

declare(strict_types=1);

namespace E100\Sdk\Http;

use E100\Sdk\Config\ClientConfig;
use E100\Sdk\Enum\Language;
use E100\Sdk\Exception\ApiException;
use E100\Sdk\Exception\AuthenticationException;
use E100\Sdk\Exception\BadRequestException;
use E100\Sdk\Exception\MissingAccessTokenException;
use E100\Sdk\Exception\NotFoundException;
use E100\Sdk\Exception\RateLimitException;
use E100\Sdk\Exception\ServerException;
use E100\Sdk\Exception\TransportException;
use E100\Sdk\Exception\UnexpectedResponseException;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamFactoryInterface;

final readonly class Transport
{
    public function __construct(
        private ClientConfig $config,
        private ClientInterface $client,
        private RequestFactoryInterface $requestFactory,
        private StreamFactoryInterface $streamFactory,
    ) {}

    /**
     * @param array<string, scalar|list<scalar>> $query
     * @param array<string, mixed>|list<mixed>|null $json
     */
    public function request(
        string $method,
        string $path,
        array $query = [],
        ?array $json = null,
        bool $authenticated = true,
        ?Language $language = null,
    ): mixed {
        $uri = $this->config->baseUri() . '/' . ltrim($path, '/');
        if ([] !== $query) {
            $uri .= '?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986);
        }

        $request = $this->requestFactory->createRequest($method, $uri)
            ->withHeader('Accept', 'application/json');

        if ($authenticated) {
            $token = $this->config->accessToken();
            if (null === $token) {
                throw new MissingAccessTokenException('An access token is required for this endpoint.');
            }

            $request = $request->withHeader('access-token', $token);
        }

        if (null !== $language) {
            $request = $request->withHeader('Accept-Language', $language->value);
        }

        if (null !== $json) {
            try {
                $body = json_encode($json, JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION);
            } catch (\JsonException $exception) {
                throw new UnexpectedResponseException('The request could not be encoded as JSON.', 0, $exception);
            }

            $request = $request
                ->withHeader('Content-Type', 'application/json')
                ->withBody($this->streamFactory->createStream($body));
        }

        try {
            $response = $this->client->sendRequest($request);
        } catch (ClientExceptionInterface $exception) {
            throw new TransportException('The E100 API request failed at the HTTP transport layer.', 0, $exception);
        }

        return $this->decode($response);
    }

    private function decode(ResponseInterface $response): mixed
    {
        $body = (string) $response->getBody();
        if (str_contains(strtolower($response->getHeaderLine('Content-Encoding')), 'gzip') && str_starts_with($body, "\x1f\x8b")) {
            $decodedBody = gzdecode($body);
            if (false === $decodedBody) {
                throw new UnexpectedResponseException('The E100 API returned an invalid gzip response.');
            }
            $body = $decodedBody;
        }

        $statusCode = $response->getStatusCode();
        if ($statusCode >= 400) {
            $this->throwApiException($statusCode, $body, $response->getHeaderLine('Retry-After'));
        }

        if (204 === $statusCode || '' === trim($body)) {
            return null;
        }

        try {
            return json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $exception) {
            throw new UnexpectedResponseException('The E100 API returned malformed JSON.', 0, $exception);
        }
    }

    private function throwApiException(int $statusCode, string $body, string $retryAfter): never
    {
        $payload = $this->decodeErrorPayload($body);
        $message = $this->errorMessage($statusCode, $payload);

        throw match ($statusCode) {
            400 => new BadRequestException($message, $statusCode, $body, $payload),
            401, 403 => new AuthenticationException($message, $statusCode, $body, $payload),
            404 => new NotFoundException($message, $statusCode, $body, $payload),
            429 => new RateLimitException(
                $message,
                $statusCode,
                $body,
                $payload,
                ctype_digit($retryAfter) ? (int) $retryAfter : null,
            ),
            500, 501, 502, 503, 504, 505, 506, 507, 508, 510, 511 => new ServerException($message, $statusCode, $body, $payload),
            default => new ApiException($message, $statusCode, $body, $payload),
        };
    }

    /** @return array<array-key, mixed>|string|null */
    private function decodeErrorPayload(string $body): array|string|null
    {
        if ('' === trim($body)) {
            return null;
        }

        try {
            $decoded = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return $body;
        }

        return is_array($decoded) || is_string($decoded) ? $decoded : $body;
    }

    /** @param array<array-key, mixed>|string|null $payload */
    private function errorMessage(int $statusCode, array|string|null $payload): string
    {
        if (is_string($payload) && '' !== trim($payload)) {
            return $payload;
        }

        if (is_array($payload)) {
            foreach (['error_description', 'message', 'error'] as $key) {
                if (isset($payload[$key]) && is_string($payload[$key])) {
                    return $payload[$key];
                }
            }

            if (isset($payload['data']) && is_array($payload['data'])) {
                foreach (['error_description', 'message', 'error'] as $key) {
                    if (isset($payload['data'][$key]) && is_string($payload['data'][$key])) {
                        return $payload['data'][$key];
                    }
                }
            }
        }

        return sprintf('The E100 API returned HTTP %d.', $statusCode);
    }
}
