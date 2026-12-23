<?php

namespace OmarAyman\EgyptValidation;

use OmarAyman\EgyptValidation\Support\Digits;

/**
 * An Egyptian vehicle licence plate in the format used since 2008: Arabic
 * letters and a number. Most plates have two or three letters and three or
 * four digits, but plates sold at the traffic department's auctions can be as
 * short as one letter and one digit.
 *
 * Army, police and diplomatic plates follow other formats and are not covered.
 */
final class LicencePlate
{
    /**
     * The 17 letters used on plates, chosen because they are easy to tell apart.
     */
    private const LETTERS = 'أبجدرسصطعفقلمنهوي';

    /**
     * Other ways of typing the same letters. The tatweel comes from "هـ".
     */
    private const SPELLINGS = ['ا' => 'أ', 'إ' => 'أ', 'آ' => 'أ', 'ى' => 'ي', 'ی' => 'ي', 'ـ' => ''];

    private function __construct(
        public readonly string $letters,
        public readonly string $number,
    ) {}

    /**
     * Accepts the letters before or after the number, with or without spaces.
     */
    public static function tryParse(mixed $value): ?self
    {
        $plate = strtr(Digits::clean($value), self::SPELLINGS);

        $letters = '(?<letters>['.self::LETTERS.']{1,3})';
        $number = '(?<number>[1-9]\d{0,3})';

        if (! preg_match("/^(?:{$letters}{$number}|{$number}{$letters})$/uJ", $plate, $parts)) {
            return null;
        }

        return new self($parts['letters'], $parts['number']);
    }

    public static function isValid(mixed $value): bool
    {
        return self::tryParse($value) !== null;
    }

    /**
     * The plate as it is usually written, e.g. "أ ب ج 1234". The letters are
     * separated so that they do not join into a word.
     */
    public function formatted(): string
    {
        return implode(' ', [...mb_str_split($this->letters), $this->number]);
    }

    public function __toString(): string
    {
        return $this->formatted();
    }
}
