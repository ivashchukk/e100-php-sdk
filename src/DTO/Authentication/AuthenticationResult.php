<?php

declare(strict_types=1);

namespace E100\Sdk\DTO\Authentication;

use E100\Sdk\Internal\Hydrator;

final readonly class AuthenticationResult
{
    public function __construct(
        public string $accessToken,
        public int $expiresIn,
        public string $refreshToken,
        public string $userId,
        public string $code,
        public ?string $tariff,
        public string $country,
        public string $fullName,
        public int $groupId,
        public string $defaultCurrency,
        public int $clientType,
        public ?string $referenceNumber,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            Hydrator::string($data, 'access_token'),
            Hydrator::int($data, 'expires_in'),
            Hydrator::string($data, 'refresh_token'),
            Hydrator::string($data, 'user_id'),
            Hydrator::string($data, 'code'),
            Hydrator::string($data, 'tarif', true),
            Hydrator::string($data, 'country'),
            Hydrator::string($data, 'fullname'),
            Hydrator::int($data, 'group_id'),
            Hydrator::string($data, 'defcur'),
            Hydrator::int($data, 'client_type'),
            Hydrator::string($data, 'REFNumber', true),
        );
    }

    /** @return array{accessToken: string, refreshToken: string} */
    public function __debugInfo(): array
    {
        return ['accessToken' => '[REDACTED]', 'refreshToken' => '[REDACTED]'];
    }
}
