<?php

namespace OmarAyman\EgyptValidation\Support;

/**
 * Normalizes user input before validation: converts Arabic-Indic and
 * Persian digits to ASCII and strips common separators.
 */
final class Digits
{
    private const ARABIC_INDIC = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];

    private const PERSIAN = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];

    private const ASCII = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

    public static function toAscii(string $value): string
    {
        return str_replace(self::PERSIAN, self::ASCII, str_replace(self::ARABIC_INDIC, self::ASCII, $value));
    }

    /**
     * Convert digits to ASCII and remove spaces, every kind of dash, dots, slashes,
     * parentheses, and the invisible marks that come with text pasted from other apps.
     */
    public static function clean(mixed $value): string
    {
        if (! is_string($value) && ! is_int($value)) {
            return '';
        }

        return (string) preg_replace('/[\s\p{Pd}\x{2212}\.\/\(\)\p{Cf}]+/u', '', self::toAscii((string) $value));
    }
}
