<?php

declare(strict_types=1);

namespace E100\Sdk\DTO\Cards;

use E100\Sdk\Internal\Assert;

final readonly class BlockCardRequest
{
    public function __construct(public string $cardNumber)
    {
        Assert::notBlank($this->cardNumber, 'cardNumber');
    }

    /** @return array{card_number: string} */
    public function toArray(): array
    {
        return ['card_number' => $this->cardNumber];
    }
}
