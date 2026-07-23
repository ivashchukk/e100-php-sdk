<?php

declare(strict_types=1);

namespace E100\Sdk;

use E100\Sdk\Api\AgentsApi;
use E100\Sdk\Api\AuthenticationApi;
use E100\Sdk\Api\CardsApi;
use E100\Sdk\Api\StationsApi;
use E100\Sdk\Api\TransactionsApi;
use E100\Sdk\Config\ClientConfig;
use E100\Sdk\DTO\Authentication\AuthenticationResult;
use E100\Sdk\Enum\Language;
use E100\Sdk\Http\Transport;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\HttpFactory;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;

final readonly class E100Client
{
    private function __construct(
        private ClientConfig $config,
        private ClientInterface $httpClient,
        private RequestFactoryInterface $requestFactory,
        private StreamFactoryInterface $streamFactory,
    ) {}

    public static function create(
        ?ClientConfig $config = null,
        ?ClientInterface $httpClient = null,
        ?RequestFactoryInterface $requestFactory = null,
        ?StreamFactoryInterface $streamFactory = null,
    ): self {
        $config ??= new ClientConfig();
        $factory = new HttpFactory();

        return new self(
            $config,
            $httpClient ?? new Client([
                'allow_redirects' => false,
                'http_errors' => false,
                'timeout' => $config->timeoutSeconds(),
            ]),
            $requestFactory ?? $factory,
            $streamFactory ?? $factory,
        );
    }

    public function withAccessToken(string|AuthenticationResult $accessToken): self
    {
        $token = $accessToken instanceof AuthenticationResult ? $accessToken->accessToken : $accessToken;

        return new self(
            $this->config->withAccessToken($token),
            $this->httpClient,
            $this->requestFactory,
            $this->streamFactory,
        );
    }

    public function withLanguage(Language $language): self
    {
        return new self(
            $this->config->withLanguage($language),
            $this->httpClient,
            $this->requestFactory,
            $this->streamFactory,
        );
    }

    public function authentication(): AuthenticationApi
    {
        return new AuthenticationApi($this->transport());
    }

    public function agents(): AgentsApi
    {
        return new AgentsApi($this->transport());
    }

    public function cards(): CardsApi
    {
        return new CardsApi($this->transport(), $this->config->language());
    }

    public function stations(): StationsApi
    {
        return new StationsApi($this->transport(), $this->config->language());
    }

    public function transactions(): TransactionsApi
    {
        return new TransactionsApi($this->transport());
    }

    private function transport(): Transport
    {
        return new Transport($this->config, $this->httpClient, $this->requestFactory, $this->streamFactory);
    }
}
