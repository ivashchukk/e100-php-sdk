<?php

declare(strict_types=1);

namespace E100\Sdk\Internal;

use DateTimeImmutable;
use E100\Sdk\Exception\UnexpectedResponseException;

final class Hydrator
{
    /** @return array<string, mixed> */
    public static function object(mixed $value, string $context = 'response'): array
    {
        if (!is_array($value) || array_is_list($value)) {
            throw new UnexpectedResponseException(sprintf('Expected %s to be a JSON object.', $context));
        }

        $object = [];
        foreach ($value as $key => $item) {
            if (!is_string($key)) {
                throw new UnexpectedResponseException(sprintf('Expected %s to have string field names.', $context));
            }
            $object[$key] = $item;
        }

        return $object;
    }

    /** @return list<mixed> */
    public static function list(mixed $value, string $context = 'response'): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new UnexpectedResponseException(sprintf('Expected %s to be a JSON list.', $context));
        }

        return $value;
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return ($nullable is true ? string|null : string)
     */
    public static function string(array $data, string $key, bool $nullable = false): ?string
    {
        $value = self::value($data, $key, $nullable);
        if (null === $value) {
            return null;
        }

        if (!is_string($value) && !is_int($value) && !is_float($value)) {
            throw self::invalidType($key, 'string', $value);
        }

        return (string) $value;
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return ($nullable is true ? int|null : int)
     */
    public static function int(array $data, string $key, bool $nullable = false): ?int
    {
        $value = self::value($data, $key, $nullable);
        if (null === $value) {
            return null;
        }

        if (is_int($value)) {
            return $value;
        }

        if (is_float($value) && floor($value) === $value) {
            return (int) $value;
        }

        if (is_string($value) && preg_match('/^-?\d+$/D', $value)) {
            return (int) $value;
        }

        throw self::invalidType($key, 'integer', $value);
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return ($nullable is true ? float|null : float)
     */
    public static function float(array $data, string $key, bool $nullable = false): ?float
    {
        $value = self::value($data, $key, $nullable);
        if (null === $value) {
            return null;
        }

        if (!is_int($value) && !is_float($value) && !(is_string($value) && is_numeric($value))) {
            throw self::invalidType($key, 'number', $value);
        }

        return (float) $value;
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return ($nullable is true ? bool|null : bool)
     */
    public static function bool(array $data, string $key, bool $nullable = false): ?bool
    {
        $value = self::value($data, $key, $nullable);
        if (null === $value) {
            return null;
        }

        if (is_bool($value)) {
            return $value;
        }

        if (0 === $value || 1 === $value || '0' === $value || '1' === $value) {
            return (bool) $value;
        }

        throw self::invalidType($key, 'boolean', $value);
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return ($nullable is true ? DateTimeImmutable|null : DateTimeImmutable)
     */
    public static function dateTime(array $data, string $key, bool $nullable = false): ?DateTimeImmutable
    {
        $value = self::string($data, $key, $nullable);
        if (null === $value) {
            return null;
        }

        try {
            return new DateTimeImmutable($value);
        } catch (\Exception $exception) {
            throw new UnexpectedResponseException(sprintf('Field "%s" contains an invalid date-time.', $key), 0, $exception);
        }
    }

    /** @param array<string, mixed> $data */
    private static function value(array $data, string $key, bool $nullable): mixed
    {
        if (!array_key_exists($key, $data)) {
            if ($nullable) {
                return null;
            }

            throw new UnexpectedResponseException(sprintf('Required response field "%s" is missing.', $key));
        }

        if (null === $data[$key] && !$nullable) {
            throw new UnexpectedResponseException(sprintf('Required response field "%s" is null.', $key));
        }

        return $data[$key];
    }

    private static function invalidType(string $key, string $expected, mixed $actual): UnexpectedResponseException
    {
        return new UnexpectedResponseException(sprintf(
            'Field "%s" must be a %s; %s received.',
            $key,
            $expected,
            get_debug_type($actual),
        ));
    }

    private function __construct() {}
}
