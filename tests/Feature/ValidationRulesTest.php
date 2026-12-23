<?php

namespace OmarAyman\EgyptValidation\Tests\Feature;

use Illuminate\Support\Facades\Validator;
use OmarAyman\EgyptValidation\Facades\Egypt;
use OmarAyman\EgyptValidation\MobileOperator;
use OmarAyman\EgyptValidation\Rules\EgyptianIban;
use OmarAyman\EgyptValidation\Rules\EgyptianLandline;
use OmarAyman\EgyptValidation\Rules\EgyptianLicencePlate;
use OmarAyman\EgyptValidation\Rules\EgyptianMobile;
use OmarAyman\EgyptValidation\Rules\EgyptianNationalId;
use OmarAyman\EgyptValidation\Rules\EgyptianPhone;
use OmarAyman\EgyptValidation\Rules\EgyptianPostalCode;
use OmarAyman\EgyptValidation\Rules\EgyptianTaxNumber;
use OmarAyman\EgyptValidation\Tests\TestCase;

class ValidationRulesTest extends TestCase
{
    public function test_string_rules_pass_for_valid_data(): void
    {
        $validator = Validator::make([
            'national_id' => '29001150123456',
            'phone' => '+20 100 123 4567',
            'iban' => 'EG380019000500000000263180002',
            'tax_number' => '123-456-789',
            'postal_code' => '11511',
        ], [
            'national_id' => 'egyptian_national_id',
            'phone' => 'egyptian_mobile',
            'iban' => 'egyptian_iban',
            'tax_number' => 'egyptian_tax_number',
            'postal_code' => 'egyptian_postal_code',
        ]);

        $this->assertTrue($validator->passes(), json_encode($validator->errors()->all()));
    }

    public function test_string_rules_fail_with_english_messages(): void
    {
        $validator = Validator::make(
            ['phone' => '0131234567', 'postal_code' => '1151'],
            ['phone' => 'egyptian_mobile', 'postal_code' => 'egyptian_postal_code'],
        );

        $this->assertSame('The phone must be a valid Egyptian mobile number.', $validator->errors()->first('phone'));
        $this->assertSame('The postal code must be a valid Egyptian postal code (5 or 7 digits).', $validator->errors()->first('postal_code'));
    }

    public function test_messages_follow_the_current_locale(): void
    {
        app()->setLocale('ar');

        $validator = Validator::make(
            ['national_id' => '123'],
            ['national_id' => 'egyptian_national_id'],
            attributes: ['national_id' => 'الرقم القومي'],
        );

        $this->assertSame('يجب أن يكون الرقم القومي رقمًا قوميًا مصريًا صحيحًا.', $validator->errors()->first('national_id'));
    }

    public function test_rule_objects_fail_with_translated_messages(): void
    {
        $validator = Validator::make(
            ['iban' => 'EG390019000500000000263180002', 'tax' => '12345'],
            ['iban' => [new EgyptianIban], 'tax' => [new EgyptianTaxNumber]],
        );

        $this->assertSame('The iban must be a valid Egyptian IBAN.', $validator->errors()->first('iban'));
        $this->assertSame('The tax must be a valid Egyptian tax registration number (9 digits).', $validator->errors()->first('tax'));
    }

    public function test_national_id_rule_checks_minimum_age(): void
    {
        $rule = (new EgyptianNationalId)->minAge(25);

        $this->assertTrue(Validator::make(['id' => '29001150123456'], ['id' => [$rule]])->passes());

        $validator = Validator::make(['id' => '30503022101248'], ['id' => [$rule]]);

        $this->assertSame('The id holder must be at least 25 years old.', $validator->errors()->first('id'));
    }

    public function test_national_id_rule_checks_maximum_age_and_gender(): void
    {
        $this->assertFalse(Validator::make(['id' => '29001150123456'], ['id' => [(new EgyptianNationalId)->maxAge(30)]])->passes());

        $validator = Validator::make(['id' => '29001150123456'], ['id' => [(new EgyptianNationalId)->female()]]);

        $this->assertSame('The id must belong to a female.', $validator->errors()->first('id'));
        $this->assertTrue(Validator::make(['id' => '30503022101248'], ['id' => [(new EgyptianNationalId)->female()]])->passes());
    }

    public function test_mobile_rule_can_limit_operators(): void
    {
        $rule = (new EgyptianMobile)->operators(MobileOperator::Vodafone, MobileOperator::Orange);

        $this->assertTrue(Validator::make(['phone' => '01001234567'], ['phone' => [$rule]])->passes());

        $validator = Validator::make(['phone' => '01512345678'], ['phone' => [$rule]]);

        $this->assertSame('The phone must be on one of these networks: Vodafone, Orange.', $validator->errors()->first('phone'));
    }

    public function test_landline_and_phone_rules(): void
    {
        $validator = Validator::make(
            ['office' => '02 2345 6789', 'contact' => '01001234567', 'contact_2' => '0882345678', 'fax' => '01001234567'],
            ['office' => 'egyptian_landline', 'contact' => 'egyptian_phone', 'contact_2' => [new EgyptianPhone], 'fax' => [new EgyptianLandline]],
        );

        $this->assertSame(['fax'], array_keys($validator->errors()->messages()));
        $this->assertSame('The fax must be a valid Egyptian landline number.', $validator->errors()->first('fax'));
        $this->assertSame('+20223456789', Egypt::landline('0223456789')?->e164());
    }

    public function test_postal_code_rule_object(): void
    {
        $this->assertTrue(Validator::make(['zip' => '٢١٥٣٢'], ['zip' => [new EgyptianPostalCode]])->passes());
    }

    public function test_postal_code_accepts_the_old_and_new_lengths_only(): void
    {
        foreach (['11511', '3759914', '1062261', '٣٧٥٩٩١٤'] as $code) {
            $this->assertTrue(EgyptianPostalCode::isValid($code), $code);
        }

        foreach (['1151', '115111', '37599140', '37599A4', '', null] as $code) {
            $this->assertFalse(EgyptianPostalCode::isValid($code), json_encode($code));
        }
    }

    public function test_licence_plate_rules(): void
    {
        $validator = Validator::make(
            ['car' => 'س أ ب ١٢٣٤', 'van' => 'هـ 3', 'bus' => 'ABC 123', 'truck' => 'خ 12'],
            ['car' => 'egyptian_licence_plate', 'van' => [new EgyptianLicencePlate], 'bus' => 'egyptian_licence_plate', 'truck' => [new EgyptianLicencePlate]],
        );

        $this->assertSame(['bus', 'truck'], array_keys($validator->errors()->messages()));
        $this->assertSame('The bus must be a valid Egyptian licence plate, such as أ ب ج 1234.', $validator->errors()->first('bus'));
        $this->assertSame('The truck must be a valid Egyptian licence plate, such as أ ب ج 1234.', $validator->errors()->first('truck'));
        $this->assertSame('س أ ب 1234', Egypt::licencePlate('١٢٣٤ س ا ب')?->formatted());
    }

    public function test_facade_parses_values(): void
    {
        $this->assertSame('+201001234567', Egypt::mobile('01001234567')?->e164());
        $this->assertSame('Cairo', Egypt::nationalId('29001150123456')?->governorate->name('en'));
        $this->assertSame('0019', Egypt::iban('EG380019000500000000263180002')?->bankCode());
        $this->assertSame('0123', Egypt::digits('٠١-٢٣'));
        $this->assertNull(Egypt::mobile('nope'));
    }
}
