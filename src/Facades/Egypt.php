<?php

namespace OmarAyman\EgyptValidation\Facades;

use Illuminate\Support\Facades\Facade;
use OmarAyman\EgyptValidation\Iban;
use OmarAyman\EgyptValidation\LandlineNumber;
use OmarAyman\EgyptValidation\LicencePlate;
use OmarAyman\EgyptValidation\MobileNumber;
use OmarAyman\EgyptValidation\NationalId;

/**
 * @method static NationalId|null nationalId(mixed $value)
 * @method static MobileNumber|null mobile(mixed $value)
 * @method static LandlineNumber|null landline(mixed $value)
 * @method static LicencePlate|null licencePlate(mixed $value)
 * @method static Iban|null iban(mixed $value)
 * @method static string digits(mixed $value)
 *
 * @see \OmarAyman\EgyptValidation\Egypt
 */
class Egypt extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \OmarAyman\EgyptValidation\Egypt::class;
    }
}
