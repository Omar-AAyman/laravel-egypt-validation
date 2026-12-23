<?php

namespace OmarAyman\EgyptValidation;

use OmarAyman\EgyptValidation\Support\Digits;

/**
 * Entry point behind the Egypt facade: parse values outside of validation.
 */
class Egypt
{
    public function nationalId(mixed $value): ?NationalId
    {
        return NationalId::tryParse($value);
    }

    public function mobile(mixed $value): ?MobileNumber
    {
        return MobileNumber::tryParse($value);
    }

    public function landline(mixed $value): ?LandlineNumber
    {
        return LandlineNumber::tryParse($value);
    }

    public function iban(mixed $value): ?Iban
    {
        return Iban::tryParse($value);
    }

    public function licencePlate(mixed $value): ?LicencePlate
    {
        return LicencePlate::tryParse($value);
    }

    /**
     * Convert Arabic-Indic digits to ASCII and strip spaces and dashes.
     */
    public function digits(mixed $value): string
    {
        return Digits::clean($value);
    }
}
