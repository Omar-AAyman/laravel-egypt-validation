# Contributing

Thanks for helping. Bug reports, data corrections and new Egyptian formats are all welcome.

## Before you start

- For a new rule or a change in behaviour, open an issue first so we can agree on the API.
- For a data correction (a governorate code, an operator prefix, a landline area code), include a source: a government page, an operator page, or a real number format you can show.
- Never post a real person's national ID, phone number or IBAN in an issue or a test. Make one up that has the right shape.

## Setup

```bash
git clone https://github.com/Omar-AAyman/laravel-egypt-validation.git
cd laravel-egypt-validation
composer install
composer test
```

## Making a change

1. Add a test that fails without your change. Value classes such as `NationalId` are tested in `tests/Unit`, rules in `tests/Feature`.
2. Keep the rule usable both ways: as a class (`new EgyptianNationalId`) and as a string (`'egyptian_national_id'`), if it is a string rule.
3. Add the error message to both `lang/en/validation.php` and `lang/ar/validation.php`. Arabic messages are in Modern Standard Arabic and do not assume the user's gender.
4. Run `composer format` (Pint) and `composer test`.
5. Add a line under "Unreleased" in `CHANGELOG.md`.

CI runs the tests on PHP 8.2 to 8.4 with Laravel 12 and 13, plus a Pint check.
