<?php

namespace OmarAyman\EgyptValidation\Tests\Unit;

use OmarAyman\EgyptValidation\MobileNumber;
use OmarAyman\EgyptValidation\MobileOperator;
use OmarAyman\EgyptValidation\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class MobileNumberTest extends TestCase
{
    /**
     * @return array<string, array{string, string, MobileOperator}>
     */
    public static function validNumbers(): array
    {
        return [
            'local' => ['01001234567', '+201001234567', MobileOperator::Vodafone],
            'e164' => ['+201112345678', '+201112345678', MobileOperator::Etisalat],
            'double zero' => ['00201212345678', '+201212345678', MobileOperator::Orange],
            'country code without plus' => ['201512345678', '+201512345678', MobileOperator::We],
            'country code with trunk zero' => ['+20 010 0123 4567', '+201001234567', MobileOperator::Vodafone],
            'dashes' => ['010-0123-4567', '+201001234567', MobileOperator::Vodafone],
            'arabic digits' => ['٠١٢٢٣٤٥٦٧٨٩', '+201223456789', MobileOperator::Orange],
        ];
    }

    #[DataProvider('validNumbers')]
    public function test_it_normalizes_valid_numbers(string $input, string $e164, MobileOperator $operator): void
    {
        $mobile = MobileNumber::tryParse($input);

        $this->assertNotNull($mobile);
        $this->assertSame($e164, $mobile->e164());
        $this->assertSame($operator, $mobile->operator);
        $this->assertSame('0'.substr($e164, 3), $mobile->national);
    }

    /**
     * @return array<string, array{mixed}>
     */
    public static function invalidNumbers(): array
    {
        return [
            'unknown operator prefix' => ['01312345678'],
            'too short' => ['0100123456'],
            'too long' => ['010012345678'],
            'landline' => ['0223456789'],
            'other country' => ['+966501234567'],
            'empty' => [''],
            'null' => [null],
        ];
    }

    #[DataProvider('invalidNumbers')]
    public function test_it_rejects_invalid_numbers(mixed $value): void
    {
        $this->assertFalse(MobileNumber::isValid($value));
    }
}
