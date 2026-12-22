# Changelog

## 1.0.0 - 2026-12-22

- Supports Laravel 12 and 13 on PHP 8.2+

- Egyptian national ID rule with birth date, age, gender and governorate, plus `minAge`, `maxAge`, `male` and `female` options
- Egyptian mobile rule with E.164 normalization, operator detection and an `operators` option
- Egyptian IBAN rule with the mod 97 check, and bank / branch / account parts
- Tax registration number and postal code rules
- Arabic and English messages, string rules and rule objects, and the `Egypt` facade
