<?php

declare(strict_types=1);

namespace E100\Sdk\Api;

use E100\Sdk\DTO\Agents\AgentBalance;
use E100\Sdk\DTO\Agents\AgentLimit;
use E100\Sdk\DTO\Agents\AgentTransaction;
use E100\Sdk\DTO\Agents\AgentTransactionsRequest;
use E100\Sdk\DTO\Agents\UpdateAgentLimitRequest;
use E100\Sdk\Internal\Assert;
use E100\Sdk\Internal\Hydrator;

final readonly class AgentsApi extends AbstractApi
{
    public function balance(string $clientCode): AgentBalance
    {
        Assert::notBlank($clientCode, 'clientCode');
        $response = Hydrator::object($this->transport->request('GET', '/agents/' . $this->encoded($clientCode) . '/balance'));

        return AgentBalance::fromArray($response);
    }

    /** @return list<AgentTransaction> */
    public function transactions(AgentTransactionsRequest $request): array
    {
        $response = Hydrator::list($this->transport->request('POST', '/agents/transactions', json: $request->toArray()));

        return array_map(
            static fn(mixed $item): AgentTransaction => AgentTransaction::fromArray(Hydrator::object($item, 'agent transaction')),
            $response,
        );
    }

    public function limit(string $clientCode): AgentLimit
    {
        Assert::notBlank($clientCode, 'clientCode');
        $response = Hydrator::object($this->transport->request('GET', '/agents/' . $this->encoded($clientCode) . '/limit'));

        return AgentLimit::fromArray($response);
    }

    public function updateLimit(string $clientCode, UpdateAgentLimitRequest $request): void
    {
        Assert::notBlank($clientCode, 'clientCode');
        $this->transport->request('PUT', '/agents/' . $this->encoded($clientCode) . '/limit', json: $request->toArray());
    }
}
