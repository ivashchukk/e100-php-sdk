<?php

declare(strict_types=1);

namespace E100\Sdk\Api;

use E100\Sdk\Http\Transport;

abstract readonly class AbstractApi
{
    public function __construct(protected Transport $transport) {}

    protected function encoded(string $pathSegment): string
    {
        return rawurlencode($pathSegment);
    }
}
