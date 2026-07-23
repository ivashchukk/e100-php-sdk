<?php

declare(strict_types=1);

namespace E100\Sdk\Exception;

final class RateLimitException extends ApiException
{
    public function __construct(
        string $message,
        int $statusCode,
        string $responseBody,
        /** @var array<array-key, mixed>|string|null */
        array|string|null $payload = null,
        private readonly ?int $retryAfterSeconds = null,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $statusCode, $responseBody, $payload, $previous);
    }

    public function retryAfterSeconds(): ?int
    {
        return $this->retryAfterSeconds;
    }
}
