<?php

namespace OmarAyman\EgyptValidation\Tests\Unit;

use OmarAyman\EgyptValidation\Gender;
use OmarAyman\EgyptValidation\Governorate;
use OmarAyman\EgyptValidation\NationalId;
use OmarAyman\EgyptValidation\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class NationalIdTest extends TestCase
{
    public function test_it_reads_birth_date_governorate_and_gender(): void
    {
        $nationalId = NationalId::tryParse('29001150123456');

        $this->assertNotNull($nationalId);
        $this->assertSame('1990-01-15', $nationalId->birthDate->toDateString());
        $this->assertSame(Governorate::Cairo, $nationalId->governorate);
        $this->assertSame(Gender::Male, $nationalId->gender);
        $this->assertSame(36, $nationalId->age());
    }

    public function test_it_reads_people_born_after_2000(): void
    {
        $nationalId = NationalId::tryParse('30503022101248');

        $this->assertSame('2005-03-02', $nationalId->birthDate->toDateString());
        $this->assertSame(Governorate::Giza, $nationalId->governorate);
        $this->assertSame(Gender::Female, $nationalId->gender);
        $this->assertTrue($nationalId->isFemale());
    }

    public function test_it_accepts_arabic_digits_and_spaces(): void
    {
        $nationalId = NationalId::tryParse('٢٩٠ ٠١١٥ ٠١٢٣ ٤٥٦');

        $this->assertSame('29001150123456', $nationalId?->number);
    }

    public function test_it_accepts_people_born_abroad(): void
    {
        $this->assertSame(Governorate::Abroad, NationalId::tryParse('29001158812345')?->governorate);
    }

    public function test_it_returns_governorate_names_in_both_languages(): void
    {
        $data = NationalId::tryParse('29001150223456')->toArray('ar');

        $this->assertSame('الإسكندرية', $data['governorate']);
        $this->assertSame('Alexandria', Governorate::Alexandria->name('en'));
    }

    /**
     * @return array<string, array{mixed}>
     */
    public static function invalidNumbers(): array
    {
        return [
            'too short' => ['2900115012345'],
            'too long' => ['290011501234567'],
            'unknown century' => ['19001150123456'],
            'impossible date' => ['29002300123456'],
            'month 13' => ['29013150123456'],
            'born in the future' => ['32701010123456'],
            'unknown governorate' => ['29001150523456'],
            'letters' => ['2900115012345A'],
            'empty' => [''],
            'null' => [null],
            'array' => [['29001150123456']],
        ];
    }

    #[DataProvider('invalidNumbers')]
    public function test_it_rejects_invalid_numbers(mixed $value): void
    {
        $this->assertNull(NationalId::tryParse($value));
        $this->assertFalse(NationalId::isValid($value));
    }
}
