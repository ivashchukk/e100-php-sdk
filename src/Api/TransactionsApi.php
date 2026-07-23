<?php

declare(strict_types=1);

namespace E100\Sdk\Api;

use E100\Sdk\DTO\Transactions\TransactionPage;
use E100\Sdk\DTO\Transactions\TransactionSearchRequest;
use E100\Sdk\Internal\Hydrator;

final readonly class TransactionsApi extends AbstractApi
{
    public function search(TransactionSearchRequest $request): TransactionPage
    {
        $response = Hydrator::object($this->transport->request('POST', '/transactions', json: $request->toArray()));

        return TransactionPage::fromArray($response);
    }
}
