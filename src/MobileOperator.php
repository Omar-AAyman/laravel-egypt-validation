<?php

namespace OmarAyman\EgyptValidation;

/**
 * Egyptian mobile operators, keyed by the two digits after the leading zero (01X).
 */
enum MobileOperator: string
{
    case Vodafone = '10';
    case Etisalat = '11';
    case Orange = '12';
    case We = '15';

    public function label(): string
    {
        return match ($this) {
            self::Vodafone => 'Vodafone',
            self::Etisalat => 'e& (Etisalat)',
            self::Orange => 'Orange',
            self::We => 'WE',
        };
    }
}
