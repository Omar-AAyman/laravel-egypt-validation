<?php

namespace OmarAyman\EgyptValidation;

use OmarAyman\EgyptValidation\Support\Digits;

/**
 * An Egyptian IBAN: EG + 2 check digits + 25 digits (bank 4, branch 4, account 17),
 * verified with the ISO 7064 mod 97 check.
 */
final class Iban
{
    private function __construct(public readonly string $value) {}

    public static function tryParse(mixed $value): ?self
    {
        $iban = strtoupper(Digits::clean($value));

        if (! preg_match('/^EG\d{27}$/', $iban)) {
            return null;
        }

        if (! self::passesMod97($iban)) {
            return null;
        }

        return new self($iban);
    }

    public static function isValid(mixed $value): bool
    {
        return self::tryParse($value) !== null;
    }

    public function bankCode(): string
    {
        return substr($this->value, 4, 4);
    }

    public function branchCode(): string
    {
        return substr($this->value, 8, 4);
    }

    public function accountNumber(): string
    {
        return substr($this->value, 12);
    }

    /**
     * The IBAN in groups of four, as printed on bank documents.
     */
    public function formatted(): string
    {
        return trim(chunk_split($this->value, 4, ' '));
    }

    private static function passesMod97(string $iban): bool
    {
        $rearranged = substr($iban, 4).substr($iban, 0, 4);
        $numeric = '';

        foreach (str_split($rearranged) as $character) {
            $numeric .= ctype_alpha($character) ? (string) (ord($character) - 55) : $character;
        }

        $remainder = 0;

        foreach (str_split($numeric, 7) as $chunk) {
            $remainder = (int) ($remainder.$chunk) % 97;
        }

        return $remainder === 1;
    }
}
