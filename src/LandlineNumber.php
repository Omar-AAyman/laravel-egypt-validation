<?php

namespace OmarAyman\EgyptValidation;

use OmarAyman\EgyptValidation\Support\Digits;

/**
 * An Egyptian landline number such as 02 2345 6789, 03 456 7890 or 088 234 5678,
 * in local or international (+20 / 0020) format.
 */
final class LandlineNumber
{
    private function __construct(
        public readonly LandlineArea $area,
        public readonly string $subscriber,
    ) {}

    public static function tryParse(mixed $value): ?self
    {
        $number = Digits::clean($value);

        if (! preg_match('/^(?:\+20|0020|20)?0?([1-9]\d{7,8})$/', $number, $parts)) {
            return null;
        }

        $significant = $parts[1];

        foreach ([1, 2] as $codeLength) {
            $area = LandlineArea::tryFrom(substr($significant, 0, $codeLength));

            if ($area !== null && strlen($significant) - $codeLength === $area->subscriberLength()) {
                return new self($area, substr($significant, $codeLength));
            }
        }

        return null;
    }

    public static function isValid(mixed $value): bool
    {
        return self::tryParse($value) !== null;
    }

    /**
     * The number as dialled inside Egypt, e.g. 0223456789.
     */
    public function national(): string
    {
        return '0'.$this->area->value.$this->subscriber;
    }

    /**
     * The number in E.164 format, e.g. +20223456789.
     */
    public function e164(): string
    {
        return '+20'.$this->area->value.$this->subscriber;
    }

    public function governorate(): Governorate
    {
        return $this->area->governorate();
    }

    public function __toString(): string
    {
        return $this->e164();
    }
}
