<?php

namespace OmarAyman\EgyptValidation\Tests\Unit;

use OmarAyman\EgyptValidation\LicencePlate;
use OmarAyman\EgyptValidation\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class LicencePlateTest extends TestCase
{
    /**
     * @return array<string, array{string, string, string}>
     */
    public static function validPlates(): array
    {
        return [
            'cairo, three digits' => ['ج د ع 444', 'جدع', '444'],
            'giza, two letters' => ['ن ر 5821', 'نر', '5821'],
            'other governorates' => ['س أ ب 1234', 'سأب', '1234'],
            'letters joined' => ['سأب1234', 'سأب', '1234'],
            'number first' => ['1234 س أ ب', 'سأب', '1234'],
            'arabic digits' => ['س أ ب ١٢٣٤', 'سأب', '1234'],
            'dashes' => ['س-أ-ب-1234', 'سأب', '1234'],
            'auction plate, one letter' => ['هـ - 3', 'ه', '3'],
            'auction plate, one digit' => ['م ه م 2', 'مهم', '2'],
            'alef without hamza' => ['ا ب ج 1234', 'أبج', '1234'],
            'alef maqsura for yeh' => ['ى ب ج 1234', 'يبج', '1234'],
        ];
    }

    #[DataProvider('validPlates')]
    public function test_it_parses_valid_plates(string $input, string $letters, string $number): void
    {
        $plate = LicencePlate::tryParse($input);

        $this->assertNotNull($plate);
        $this->assertSame($letters, $plate->letters);
        $this->assertSame($number, $plate->number);
    }

    public function test_every_spelling_gives_the_same_formatted_plate(): void
    {
        foreach (['أبج1234', '١٢٣٤ ا ب ج', 'أ-ب-ج 1234'] as $input) {
            $plate = LicencePlate::tryParse($input);

            $this->assertSame('أ ب ج 1234', $plate?->formatted());
            $this->assertSame('أ ب ج 1234', (string) $plate);
        }
    }

    /**
     * @return array<string, array{mixed}>
     */
    public static function invalidPlates(): array
    {
        return [
            'letter not used on plates' => ['خ ب ج 1234'],
            'four letters' => ['أ ب ج د 123'],
            'five digits' => ['أ ب ج 12345'],
            'starts with zero' => ['أ ب ج 0123'],
            'letters only' => ['أ ب ج'],
            'digits only' => ['1234'],
            'letters on both sides' => ['أ 123 ب'],
            'latin letters' => ['ABG 1234'],
            'trailing text' => ['أ ب ج 1234 x'],
            'invalid utf-8' => ["\xB1\x31"],
            'array' => [['أ ب ج 1234']],
            'integer' => [1234],
            'empty' => [''],
            'null' => [null],
        ];
    }

    #[DataProvider('invalidPlates')]
    public function test_it_rejects_invalid_plates(mixed $value): void
    {
        $this->assertFalse(LicencePlate::isValid($value));
    }
}
