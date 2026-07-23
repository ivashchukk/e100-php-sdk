<?php

declare(strict_types=1);

namespace E100\Sdk\Enum;

enum Language: string
{
    case English = 'en';
    case Polish = 'pl';
    case Russian = 'ru';
    case Spanish = 'es';
    case Ukrainian = 'uk';
    case Lithuanian = 'lt';
    case Turkish = 'tr';

    public function isCoreLanguage(): bool
    {
        return match ($this) {
            self::English, self::Polish, self::Russian => true,
            default => false,
        };
    }
}
