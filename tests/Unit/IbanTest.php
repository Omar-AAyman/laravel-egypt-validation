<?php

namespace OmarAyman\EgyptValidation\Tests\Unit;

use OmarAyman\EgyptValidation\Iban;
use OmarAyman\EgyptValidation\Tests\TestCase;

class IbanTest extends TestCase
{
    private const VALID = 'EG380019000500000000263180002';

    public function test_it_accepts_a_valid_iban_and_splits_it(): void
    {
        $iban = Iban::tryParse(self::VALID);

        $this->assertNotNull($iban);
        $this->assertSame('0019', $iban->bankCode());
        $this->assertSame('0005', $iban->branchCode());
        $this->assertSame('00000000263180002', $iban->accountNumber());
        $this->assertSame('EG38 0019 0005 0000 0000 2631 8000 2', $iban->formatted());
    }

    public function test_it_accepts_lowercase_and_spaces(): void
    {
        $this->assertTrue(Iban::isValid('eg38 0019 0005 0000 0000 2631 8000 2'));
    }

    public function test_it_rejects_a_wrong_check_digit(): void
    {
        $this->assertFalse(Iban::isValid('EG390019000500000000263180002'));
    }

    public function test_it_rejects_a_typo_in_the_account_number(): void
    {
        $this->assertFalse(Iban::isValid('EG380019000500000000263180003'));
    }

    public function test_it_rejects_other_countries_and_wrong_lengths(): void
    {
        $this->assertFalse(Iban::isValid('SA0380000000608010167519'));
        $this->assertFalse(Iban::isValid('EG38001900050000000026318000'));
        $this->assertFalse(Iban::isValid(null));
    }
}
