<?php

namespace OmarAyman\EgyptValidation\Tests\Unit;

use OmarAyman\EgyptValidation\Governorate;
use OmarAyman\EgyptValidation\LandlineArea;
use OmarAyman\EgyptValidation\LandlineNumber;
use OmarAyman\EgyptValidation\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class LandlineNumberTest extends TestCase
{
    /**
     * @return array<string, array{string, string, LandlineArea}>
     */
    public static function validNumbers(): array
    {
        return [
            'cairo' => ['02 2345 6789', '+20223456789', LandlineArea::GreaterCairo],
            'giza (same 02 code)' => ['0233456789', '+20233456789', LandlineArea::GreaterCairo],
            'alexandria' => ['03-456-7890', '+2034567890', LandlineArea::Alexandria],
            'asyut' => ['088 234 5678', '+20882345678', LandlineArea::Asyut],
            'mansoura international' => ['+20 50 234 5678', '+20502345678', LandlineArea::Dakahlia],
            'aswan double zero' => ['0020972345678', '+20972345678', LandlineArea::Aswan],
            'benha arabic digits' => ['٠١٣٢٣٤٥٦٧٨', '+20132345678', LandlineArea::Qalyubia],
        ];
    }

    #[DataProvider('validNumbers')]
    public function test_it_parses_valid_numbers(string $input, string $e164, LandlineArea $area): void
    {
        $landline = LandlineNumber::tryParse($input);

        $this->assertNotNull($landline);
        $this->assertSame($e164, $landline->e164());
        $this->assertSame($area, $landline->area);
        $this->assertSame('0'.substr($e164, 3), $landline->national());
    }

    public function test_it_knows_the_governorate(): void
    {
        $this->assertSame(Governorate::Luxor, LandlineNumber::tryParse('0952345678')?->governorate());
    }

    /**
     * @return array<string, array{mixed}>
     */
    public static function invalidNumbers(): array
    {
        return [
            'cairo too short' => ['022345678'],
            'alexandria too long' => ['0345678901'],
            'unknown area code' => ['0712345678'],
            'mobile number' => ['01001234567'],
            'empty' => [''],
            'null' => [null],
        ];
    }

    #[DataProvider('invalidNumbers')]
    public function test_it_rejects_invalid_numbers(mixed $value): void
    {
        $this->assertFalse(LandlineNumber::isValid($value));
    }
}
