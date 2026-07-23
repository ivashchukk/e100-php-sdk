<?php

declare(strict_types=1);

namespace E100\Sdk\Api;

use E100\Sdk\DTO\Cards\BlockCardRequest;
use E100\Sdk\DTO\Cards\CardInfo;
use E100\Sdk\Enum\Language;
use E100\Sdk\Internal\Assert;
use E100\Sdk\Internal\Hydrator;

final readonly class CardsApi extends AbstractApi
{
    public function __construct(\E100\Sdk\Http\Transport $transport, private Language $defaultLanguage)
    {
        parent::__construct($transport);
    }

    public function block(BlockCardRequest $request): void
    {
        $this->transport->request('POST', '/cards/stop-lists/block', json: $request->toArray());
    }

    public function info(string $card, ?Language $language = null): CardInfo
    {
        Assert::notBlank($card, 'card');
        $response = Hydrator::object($this->transport->request(
            'GET',
            '/cards/info/card/' . $this->encoded($card),
            language: $language ?? $this->defaultLanguage,
        ));

        return CardInfo::fromArray($response);
    }
}
