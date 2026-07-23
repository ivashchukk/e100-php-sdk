<?php

declare(strict_types=1);

namespace E100\Sdk\Config;

use E100\Sdk\Enum\Language;
use E100\Sdk\Exception\ValidationException;

final readonly class ClientConfig
{
    public function __construct(
        private string $baseUri = 'https://publicapi.e100.eu',
        private ?string $accessToken = null,
        private Language $language = Language::English,
        private float $timeoutSeconds = 30.0,
    ) {
        if (false === filter_var($this->baseUri, FILTER_VALIDATE_URL)) {
            throw new ValidationException('The base URI must be a valid absolute URL.');
        }

        $scheme = parse_url($this->baseUri, PHP_URL_SCHEME);
        if (!in_array($scheme, ['http', 'https'], true)) {
            throw new ValidationException('The base URI must use HTTP or HTTPS.');
        }

        if (null !== $this->accessToken && '' === trim($this->accessToken)) {
            throw new ValidationException('The access token cannot be empty.');
        }

        if ($this->timeoutSeconds <= 0) {
            throw new ValidationException('The timeout must be greater than zero.');
        }
    }

    public function baseUri(): string
    {
        return rtrim($this->baseUri, '/');
    }

    public function accessToken(): ?string
    {
        return $this->accessToken;
    }

    public function language(): Language
    {
        return $this->language;
    }

    public function timeoutSeconds(): float
    {
        return $this->timeoutSeconds;
    }

    public function withAccessToken(string $accessToken): self
    {
        return new self($this->baseUri, $accessToken, $this->language, $this->timeoutSeconds);
    }

    public function withLanguage(Language $language): self
    {
        return new self($this->baseUri, $this->accessToken, $language, $this->timeoutSeconds);
    }

    public function withBaseUri(string $baseUri): self
    {
        return new self($baseUri, $this->accessToken, $this->language, $this->timeoutSeconds);
    }
}
