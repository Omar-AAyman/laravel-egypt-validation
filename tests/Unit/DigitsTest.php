<?php

namespace OmarAyman\EgyptValidation\Tests\Unit;

use OmarAyman\EgyptValidation\Iban;
use OmarAyman\EgyptValidation\LicencePlate;
use OmarAyman\EgyptValidation\MobileNumber;
use OmarAyman\EgyptValidation\NationalId;
use OmarAyman\EgyptValidation\Support\Digits;
use OmarAyman\EgyptValidation\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class DigitsTest extends TestCase
{
    /**
     * @return array<string, array{string}>
     */
    public static function pastedNumbers(): array
    {
        return [
            'en dash' => ["010\u{2013}0123\u{2013}4567"],
            'non-breaking hyphen' => ["010\u{2011}0123\u{2011}4567"],
            'minus sign' => ["010\u{2212}0123\u{2212}4567"],
            'embedding marks from a contact card' => ["\u{202A}010 0123 4567\u{202C}"],
            'isolate marks' => ["\u{2066}01001234567\u{2069}"],
            'zero-width space' => ["\u{200B}01001234567"],
            'byte order mark' => ["\u{FEFF}01001234567"],
        ];
    }

    #[DataProvider('pastedNumbers')]
    public function test_it_reads_numbers_pasted_from_other_apps(string $input): void
    {
        $this->assertSame('01001234567', Digits::clean($input));
        $this->assertSame('+201001234567', MobileNumber::tryParse($input)?->e164());
    }

    public function test_other_values_can_be_pasted_too(): void
    {
        $this->assertTrue(NationalId::isValid("\u{202A}29001150123456\u{202C}"));
        $this->assertTrue(Iban::isValid("\u{2066}EG38 0019 0005 0000 0000 2631 8000 2\u{2069}"));
        $this->assertSame('أ ب ج 1234', LicencePlate::tryParse("أ ب ج \u{2013} 1234")?->formatted());
    }

    public function test_it_does_not_hide_real_mistakes(): void
    {
        $this->assertSame('0100123456x', Digits::clean('0100123456x'));
        $this->assertSame('010_0123', Digits::clean('010_0123'));
        $this->assertSame('', Digits::clean("\xB1\x31"));
        $this->assertSame('', Digits::clean(null));
    }
}
