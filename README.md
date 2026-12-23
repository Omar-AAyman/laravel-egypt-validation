# Laravel Egypt Validation

[![Tests](https://github.com/Omar-AAyman/laravel-egypt-validation/actions/workflows/tests.yml/badge.svg)](https://github.com/Omar-AAyman/laravel-egypt-validation/actions/workflows/tests.yml)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777bb4)
![Laravel](https://img.shields.io/badge/Laravel-12%20%7C%2013-ff2d20)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

Validation rules for Egyptian data in Laravel: **national ID, mobile and landline numbers, IBAN, tax registration number, licence plates and postal code**. The national ID rule also tells you the holder's birth date, age, gender and governorate. Messages ship in Arabic and English.

[العربية ↓](#بالعربية)

```php
$request->validate([
    'national_id' => ['required', (new EgyptianNationalId)->minAge(18)],
    'phone'       => ['required', 'egyptian_mobile'],
    'iban'        => ['nullable', 'egyptian_iban'],
]);

Egypt::nationalId('29001150123456')->governorate->nameAr(); // القاهرة
Egypt::mobile('٠١٠ ٠١٢٣ ٤٥٦٧')->e164();                      // +201001234567
```

## Why

Most Egyptian forms check a national ID with `digits:14` and a phone with a regex copied from a forum. Both let bad data in: a 14-digit number born on February 30th, a governorate code that does not exist, a phone typed as `+20 010…` that never matches, or Arabic digits from a phone keyboard. This package does the real checks and reads Arabic-Indic digits, spaces and dashes.

## Install

```bash
composer require omar-aayman/laravel-egypt-validation
```

The service provider and the `Egypt` facade register themselves. To edit the messages:

```bash
php artisan vendor:publish --tag=egypt-validation-lang
```

## Rules

| String rule | Rule object | Checks |
| --- | --- | --- |
| `egyptian_national_id` | `new EgyptianNationalId` | 14 digits, century, a real birth date that is not in the future, a known governorate code |
| `egyptian_mobile` | `new EgyptianMobile` | `010`, `011`, `012`, `015` numbers in local or international format |
| `egyptian_landline` | `new EgyptianLandline` | `02` + 8 digits (Greater Cairo), `03` + 7 digits (Alexandria), or a two-digit area code + 7 digits |
| `egyptian_phone` | `new EgyptianPhone` | a mobile **or** a landline number |
| `egyptian_iban` | `new EgyptianIban` | `EG` + 27 digits and the ISO 7064 mod 97 check digits |
| `egyptian_tax_number` | `new EgyptianTaxNumber` | 9 digits, with or without dashes (`123-456-789`) |
| `egyptian_licence_plate` | `new EgyptianLicencePlate` | 1 to 3 of the 17 Arabic letters used on plates and a number of 1 to 4 digits, in either order |
| `egyptian_postal_code` | `new EgyptianPostalCode` | 7 digits (the current system) or 5 digits (the older one) |

All rules accept Arabic-Indic digits (`٠١٢٣`) and ignore spaces and dashes.

### National ID options

```php
use OmarAyman\EgyptValidation\Rules\EgyptianNationalId;

'national_id' => [(new EgyptianNationalId)->minAge(18)],
'national_id' => [(new EgyptianNationalId)->maxAge(60)],
'national_id' => [(new EgyptianNationalId)->female()],
```

### Limit mobile operators

```php
use OmarAyman\EgyptValidation\MobileOperator;
use OmarAyman\EgyptValidation\Rules\EgyptianMobile;

'phone' => [(new EgyptianMobile)->operators(MobileOperator::Vodafone, MobileOperator::Orange)],
```

## Reading the data

Every parser returns `null` for invalid input, so you can use it after validation or on its own.

```php
use OmarAyman\EgyptValidation\Facades\Egypt;

$id = Egypt::nationalId('29001150123456');

$id->birthDate;          // CarbonImmutable 1990-01-15
$id->age();              // 36
$id->gender;             // Gender::Male
$id->governorate;        // Governorate::Cairo
$id->governorate->name(); // "Cairo", or "القاهرة" when the app locale is ar
$id->toArray();          // number, birth_date, age, gender, governorate_code, governorate

$mobile = Egypt::mobile('00201112345678');

$mobile->e164();         // +201112345678 (store this)
$mobile->national;       // 01112345678
$mobile->operator;       // MobileOperator::Etisalat

$landline = Egypt::landline('088 234 5678');

$landline->e164();       // +20882345678
$landline->area;         // LandlineArea::Asyut
$landline->governorate(); // Governorate::Asyut

$iban = Egypt::iban('eg38 0019 0005 0000 0000 2631 8000 2');

$iban->formatted();      // EG38 0019 0005 0000 0000 2631 8000 2
$iban->bankCode();       // 0019
$iban->accountNumber();  // 00000000263180002

$plate = Egypt::licencePlate('١٢٣٤ س ا ب');

$plate->formatted();     // س أ ب 1234 (store this)
$plate->letters;         // سأب
$plate->number;          // 1234

Egypt::digits('٠١٠-١٢٣'); // 010123
```

Normalize before you save, so the same person is not stored twice:

```php
$user->phone = Egypt::mobile($request->phone)->e164();
```

## What the national ID check does not do

The 14th digit is a check digit, but its algorithm has never been officially published, and the community guesses disagree. Rather than reject real IDs, this package does not verify it. It also cannot tell you whether an ID was actually issued; for that you need an official service.

## What the licence plate check does not do

It covers the plates issued since 2008, including short ones sold at auction such as `هـ 3`. It does not cover army, police or diplomatic plates, and it does not guess the governorate, because Cairo, Giza and auction plates do not follow the letter codes.

## Testing

```bash
composer test
```

Tests run on PHP 8.2 to 8.4 with Laravel 12 and 13.

## Contributing

Issues and pull requests are welcome, especially new Egyptian formats (such as the commercial register) or corrections to the governorate list.

## License

MIT. See [LICENSE](LICENSE).

---

<div dir="rtl">

## بالعربية

حزمة تحقق (Validation) لبيانات مصرية في Laravel: **الرقم القومي، وأرقام الهاتف المحمول والأرضي، والآيبان، ورقم التسجيل الضريبي، ولوحات المركبات، والرمز البريدي**. وتستخرج من الرقم القومي تاريخ الميلاد والعمر والنوع والمحافظة. رسائل الخطأ متاحة بالعربية والإنجليزية.

### لماذا؟

أغلب النماذج تتحقق من الرقم القومي بـ `digits:14` فقط، فتقبل رقمًا تاريخ ميلاده ٣٠ فبراير أو كود محافظة غير موجود. وتفشل في قبول رقم هاتف مكتوب بصيغة `+20 010…` أو بأرقام عربية من لوحة مفاتيح الهاتف. هذه الحزمة تجري الفحص الحقيقي وتقبل الأرقام العربية والمسافات والشرطات.

### التثبيت

```bash
composer require omar-aayman/laravel-egypt-validation
```

### الاستخدام

```php
$request->validate([
    'national_id' => ['required', (new EgyptianNationalId)->minAge(18)],
    'phone'       => ['required', 'egyptian_mobile'],
    'iban'        => ['nullable', 'egyptian_iban'],
]);

$id = Egypt::nationalId('29001150123456');
$id->governorate->nameAr(); // القاهرة
$id->age();                 // 36

Egypt::mobile('٠١٠ ٠١٢٣ ٤٥٦٧')->e164(); // +201001234567
```

احفظ رقم الهاتف بصيغة `e164()` حتى لا يُسجَّل الشخص نفسه مرتين بصيغتين مختلفتين.

### ملاحظة عن الرقم القومي

الرقم الأخير (الرابع عشر) رقم تحقق، لكن طريقة حسابه غير منشورة رسميًا، لذلك لا تتحقق منه الحزمة حتى لا ترفض أرقامًا صحيحة. ولا تستطيع الحزمة التأكد من أن الرقم صادر فعلًا؛ فذلك يحتاج إلى خدمة رسمية.

</div>
