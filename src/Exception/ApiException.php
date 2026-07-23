<?php

declare(strict_types=1);

namespace E100\Sdk\Exception;

class ApiException extends E100Exception
{
    /** @param array<array-key, mixed>|string|null $payload */
    public function __construct(
        string $message,
        private readonly int $statusCode,
        private readonly string $responseBody,
        private readonly array|string|null $payload = null,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $statusCode, $previous);
    }

    public function statusCode(): int
    {
        return $this->statusCode;
    }

    public function responseBody(): string
    {
        return $this->responseBody;
    }

    /** @return array<array-key, mixed>|string|null */
    public function payload(): array|string|null
    {
        return $this->payload;
    }
}
