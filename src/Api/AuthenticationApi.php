<?php

declare(strict_types=1);

namespace E100\Sdk\Api;

use E100\Sdk\DTO\Authentication\AuthenticationRequest;
use E100\Sdk\DTO\Authentication\AuthenticationResult;
use E100\Sdk\Internal\Hydrator;

final readonly class AuthenticationApi extends AbstractApi
{
    public function authenticate(AuthenticationRequest $request): AuthenticationResult
    {
        $response = Hydrator::object($this->transport->request(
            'POST',
            '/token',
            json: $request->toArray(),
            authenticated: false,
        ));

        return AuthenticationResult::fromArray(Hydrator::object($response['data'] ?? null, 'authentication data'));
    }
}
