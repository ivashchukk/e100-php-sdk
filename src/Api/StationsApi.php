<?php

declare(strict_types=1);

namespace E100\Sdk\Api;

use E100\Sdk\DTO\Stations\StationBrand;
use E100\Sdk\DTO\Stations\StationCategory;
use E100\Sdk\DTO\Stations\StationDetailsPage;
use E100\Sdk\DTO\Stations\StationDetailsRequest;
use E100\Sdk\DTO\Stations\StationPriceCollection;
use E100\Sdk\DTO\Stations\StationPricesRequest;
use E100\Sdk\Enum\Language;
use E100\Sdk\Exception\ValidationException;
use E100\Sdk\Http\Transport;
use E100\Sdk\Internal\Hydrator;

final readonly class StationsApi extends AbstractApi
{
    public function __construct(Transport $transport, private Language $defaultLanguage)
    {
        parent::__construct($transport);
    }

    /** @return list<StationBrand> */
    public function brands(): array
    {
        $response = Hydrator::list($this->transport->request('GET', '/stations/brands'));

        return array_map(
            static fn(mixed $item): StationBrand => StationBrand::fromArray(Hydrator::object($item, 'station brand')),
            $response,
        );
    }

    /** @return list<StationCategory> */
    public function categories(?Language $language = null): array
    {
        $language = $this->coreLanguage($language);
        $response = Hydrator::list($this->transport->request('GET', '/stations/categories', language: $language));

        return array_map(
            static fn(mixed $item): StationCategory => StationCategory::fromArray(Hydrator::object($item, 'station category')),
            $response,
        );
    }

    public function details(StationDetailsRequest $request, ?Language $language = null): StationDetailsPage
    {
        $response = Hydrator::object($this->transport->request(
            'POST',
            '/stations/details',
            json: $request->toArray(),
            language: $this->coreLanguage($language),
        ));

        return StationDetailsPage::fromArray($response);
    }

    public function prices(StationPricesRequest $request): StationPriceCollection
    {
        $response = Hydrator::object($this->transport->request(
            'POST',
            '/stations/prices',
            query: $request->query(),
            json: $request->body(),
        ));

        return StationPriceCollection::fromArray($response);
    }

    private function coreLanguage(?Language $language): Language
    {
        $language ??= $this->defaultLanguage;
        if (!$language->isCoreLanguage()) {
            throw new ValidationException('This station endpoint supports only English, Polish, and Russian.');
        }

        return $language;
    }
}
