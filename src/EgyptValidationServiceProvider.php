<?php

namespace OmarAyman\EgyptValidation;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Validator as LaravelValidator;
use OmarAyman\EgyptValidation\Rules\EgyptianPhone;
use OmarAyman\EgyptValidation\Rules\EgyptianPostalCode;
use OmarAyman\EgyptValidation\Rules\EgyptianTaxNumber;

class EgyptValidationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Egypt::class);
    }

    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'egypt-validation');

        $this->publishes([
            __DIR__.'/../lang' => $this->app->langPath('vendor/egypt-validation'),
        ], 'egypt-validation-lang');

        $this->registerStringRule('egyptian_national_id', 'national_id', fn (mixed $value): bool => NationalId::isValid($value));
        $this->registerStringRule('egyptian_mobile', 'mobile', fn (mixed $value): bool => MobileNumber::isValid($value));
        $this->registerStringRule('egyptian_landline', 'landline', fn (mixed $value): bool => LandlineNumber::isValid($value));
        $this->registerStringRule('egyptian_phone', 'phone', fn (mixed $value): bool => EgyptianPhone::isValid($value));
        $this->registerStringRule('egyptian_iban', 'iban', fn (mixed $value): bool => Iban::isValid($value));
        $this->registerStringRule('egyptian_tax_number', 'tax_number', fn (mixed $value): bool => EgyptianTaxNumber::isValid($value));
        $this->registerStringRule('egyptian_licence_plate', 'licence_plate', fn (mixed $value): bool => LicencePlate::isValid($value));
        $this->registerStringRule('egyptian_postal_code', 'postal_code', fn (mixed $value): bool => EgyptianPostalCode::isValid($value));
    }

    /**
     * Register a string rule such as 'egyptian_mobile'. The message is translated
     * when the rule runs, so it follows the locale of the current request.
     *
     * @param  \Closure(mixed): bool  $passes
     */
    private function registerStringRule(string $rule, string $messageKey, \Closure $passes): void
    {
        Validator::extend($rule, function (string $attribute, mixed $value, array $parameters, LaravelValidator $validator) use ($rule, $messageKey, $passes): bool {
            $validator->fallbackMessages[$rule] = trans('egypt-validation::validation.'.$messageKey);

            return $passes($value);
        });
    }
}
