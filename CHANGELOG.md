# Changelog

## Unreleased

## 1.2.1 - 2026-12-26

- Numbers pasted with long dashes, direction marks or zero-width characters are now read correctly

## 1.2.0 - 2026-12-23

- Licence plate rule (`egyptian_licence_plate`) and `Egypt::licencePlate()`
- `egyptian_postal_code` now accepts the seven-digit national postcode as well as the older five-digit one
- Contributing guide, issue templates and Dependabot

## 1.1.0 - 2026-12-22

- Egyptian landline rule (`egyptian_landline`) with area code, governorate and E.164 output
- `egyptian_phone` rule that accepts a mobile or a landline number
- `Egypt::landline()` on the facade

## 1.0.0 - 2026-12-22

- Supports Laravel 12 and 13 on PHP 8.2+

- Egyptian national ID rule with birth date, age, gender and governorate, plus `minAge`, `maxAge`, `male` and `female` options
- Egyptian mobile rule with E.164 normalization, operator detection and an `operators` option
- Egyptian IBAN rule with the mod 97 check, and bank / branch / account parts
- Tax registration number and postal code rules
- Arabic and English messages, string rules and rule objects, and the `Egypt` facade
