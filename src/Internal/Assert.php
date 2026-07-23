<?php

declare(strict_types=1);

namespace E100\Sdk\Internal;

use E100\Sdk\Exception\ValidationException;

final class Assert
{
    public static function notBlank(string $value, string $field): void
    {
        if ('' === trim($value)) {
            throw new ValidationException(sprintf('%s cannot be empty.', $field));
        }
    }

    public static function range(int $value, int $minimum, int $maximum, string $field): void
    {
        if ($value < $minimum || $value > $maximum) {
            throw new ValidationException(sprintf('%s must be between %d and %d.', $field, $minimum, $maximum));
        }
    }

    /** @param array<array-key, mixed> $values */
    public static function listOf(array $values, string $type, string $field): void
    {
        if (!array_is_list($values)) {
            throw new ValidationException(sprintf('%s must be a list.', $field));
        }

        foreach ($values as $value) {
            $valid = match ($type) {
                'string' => is_string($value),
                'int' => is_int($value),
                default => false,
            };
            if (!$valid) {
                throw new ValidationException(sprintf('%s must contain only %s values.', $field, $type));
            }

            if (is_string($value) && '' === trim($value)) {
                throw new ValidationException(sprintf('%s cannot contain empty strings.', $field));
            }
        }
    }

    private function __construct() {}
}
