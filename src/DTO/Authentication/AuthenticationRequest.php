<?php

declare(strict_types=1);

namespace E100\Sdk\DTO\Authentication;

use E100\Sdk\Exception\ValidationException;
use E100\Sdk\Internal\Assert;

final readonly class AuthenticationRequest
{
    public function __construct(
        public string $username,
        #[\SensitiveParameter]
        public string $password,
        public string $grantType = 'password',
        public string $clientId = 'external_app',
    ) {
        Assert::notBlank($this->username, 'username');
        Assert::notBlank($this->password, 'password');

        if ('password' !== $this->grantType) {
            throw new ValidationException('grantType must be "password".');
        }

        if ('external_app' !== $this->clientId) {
            throw new ValidationException('clientId must be "external_app".');
        }
    }

    /** @return array{grant_type: string, client_id: string, username: string, password: string} */
    public function toArray(): array
    {
        return [
            'grant_type' => $this->grantType,
            'client_id' => $this->clientId,
            'username' => $this->username,
            'password' => $this->password,
        ];
    }

    /** @return array{username: string, password: string, grantType: string, clientId: string} */
    public function __debugInfo(): array
    {
        return [
            'username' => $this->username,
            'password' => '[REDACTED]',
            'grantType' => $this->grantType,
            'clientId' => $this->clientId,
        ];
    }
}
