<?php

namespace OmarAyman\EgyptValidation\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use OmarAyman\EgyptValidation\MobileNumber;
use OmarAyman\EgyptValidation\MobileOperator;

class EgyptianMobile implements ValidationRule
{
    /** @var list<MobileOperator> */
    private array $allowedOperators = [];

    /**
     * Accept only numbers on these operators.
     */
    public function operators(MobileOperator ...$operators): static
    {
        $this->allowedOperators = array_values($operators);

        return $this;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $mobile = MobileNumber::tryParse($value);

        if ($mobile === null) {
            $fail('egypt-validation::validation.mobile')->translate();

            return;
        }

        if ($this->allowedOperators !== [] && ! in_array($mobile->operator, $this->allowedOperators, true)) {
            $fail('egypt-validation::validation.mobile_operator')->translate([
                'operators' => implode(', ', array_map(fn (MobileOperator $operator): string => $operator->label(), $this->allowedOperators)),
            ]);
        }
    }
}
