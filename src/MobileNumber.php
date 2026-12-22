<?php

namespace OmarAyman\EgyptValidation;

use OmarAyman\EgyptValidation\Support\Digits;

/**
 * An Egyptian mobile number. Accepts 01XXXXXXXXX, +201XXXXXXXXX, 00201XXXXXXXXX
 * and 201XXXXXXXXX, with spaces, dashes or Arabic-Indic digits.
 */
final class MobileNumber
{
    private function __construct(
        public readonly string $national,
        public readonly MobileOperator $operator,
    ) {}

    public static function tryParse(mixed $value): ?self
    {
        $number = Digits::clean($value);

        if (! preg_match('/^(?:\+20|0020|20)?0?(1\d{9})$/', $number, $parts)) {
            return null;
        }

        $operator = MobileOperator::tryFrom(substr($parts[1], 0, 2));

        if ($operator === null) {
            return null;
        }

        return new self('0'.$parts[1], $operator);
    }

    public static function isValid(mixed $value): bool
    {
        return self::tryParse($value) !== null;
    }

    /**
     * The number in E.164 format, e.g. +201001234567.
     */
    public function e164(): string
    {
        return '+20'.substr($this->national, 1);
    }

    public function __toString(): string
    {
        return $this->e164();
    }
}
