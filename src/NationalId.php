<?php

namespace OmarAyman\EgyptValidation;

use Carbon\CarbonImmutable;
use OmarAyman\EgyptValidation\Support\Digits;

/**
 * An Egyptian national ID (الرقم القومي).
 *
 * Layout of the 14 digits:
 *  - 1      century of birth (2 = 1900s, 3 = 2000s)
 *  - 2–7    birth date as YYMMDD
 *  - 8–9    governorate code
 *  - 10–13  sequence number; digit 13 is odd for males and even for females
 *  - 14     check digit (its algorithm is not officially published, so it is not verified)
 */
final class NationalId
{
    private function __construct(
        public readonly string $number,
        public readonly CarbonImmutable $birthDate,
        public readonly Governorate $governorate,
        public readonly Gender $gender,
    ) {}

    /**
     * Parse a national ID, returning null when it is not valid.
     */
    public static function tryParse(mixed $value): ?self
    {
        $number = Digits::clean($value);

        if (! preg_match('/^([23])(\d{2})(\d{2})(\d{2})(\d{2})\d{3}(\d)\d$/', $number, $parts)) {
            return null;
        }

        [, $century, $year, $month, $day, $governorateCode, $genderDigit] = $parts;

        $fullYear = ($century === '2' ? 1900 : 2000) + (int) $year;

        if (! checkdate((int) $month, (int) $day, $fullYear)) {
            return null;
        }

        $birthDate = CarbonImmutable::create($fullYear, (int) $month, (int) $day)->startOfDay();

        if ($birthDate->isFuture()) {
            return null;
        }

        $governorate = Governorate::tryFrom($governorateCode);

        if ($governorate === null) {
            return null;
        }

        $gender = ((int) $genderDigit) % 2 === 1 ? Gender::Male : Gender::Female;

        return new self($number, $birthDate, $governorate, $gender);
    }

    public static function isValid(mixed $value): bool
    {
        return self::tryParse($value) !== null;
    }

    public function age(): int
    {
        return (int) $this->birthDate->diffInYears(CarbonImmutable::now()->startOfDay());
    }

    public function isMale(): bool
    {
        return $this->gender === Gender::Male;
    }

    public function isFemale(): bool
    {
        return $this->gender === Gender::Female;
    }

    /**
     * @return array{number: string, birth_date: string, age: int, gender: string, governorate_code: string, governorate: string}
     */
    public function toArray(?string $locale = null): array
    {
        return [
            'number' => $this->number,
            'birth_date' => $this->birthDate->toDateString(),
            'age' => $this->age(),
            'gender' => $this->gender->value,
            'governorate_code' => $this->governorate->value,
            'governorate' => $this->governorate->name($locale),
        ];
    }
}
