<?php

namespace OmarAyman\EgyptValidation\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use OmarAyman\EgyptValidation\Gender;
use OmarAyman\EgyptValidation\NationalId;

class EgyptianNationalId implements ValidationRule
{
    private ?int $minimumAge = null;

    private ?int $maximumAge = null;

    private ?Gender $gender = null;

    /**
     * Require the holder to be at least this many years old.
     */
    public function minAge(int $years): static
    {
        $this->minimumAge = $years;

        return $this;
    }

    /**
     * Require the holder to be at most this many years old.
     */
    public function maxAge(int $years): static
    {
        $this->maximumAge = $years;

        return $this;
    }

    public function male(): static
    {
        $this->gender = Gender::Male;

        return $this;
    }

    public function female(): static
    {
        $this->gender = Gender::Female;

        return $this;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $nationalId = NationalId::tryParse($value);

        if ($nationalId === null) {
            $fail('egypt-validation::validation.national_id')->translate();

            return;
        }

        if ($this->minimumAge !== null && $nationalId->age() < $this->minimumAge) {
            $fail('egypt-validation::validation.national_id_min_age')->translate(['age' => $this->minimumAge]);

            return;
        }

        if ($this->maximumAge !== null && $nationalId->age() > $this->maximumAge) {
            $fail('egypt-validation::validation.national_id_max_age')->translate(['age' => $this->maximumAge]);

            return;
        }

        if ($this->gender !== null && $nationalId->gender !== $this->gender) {
            $fail('egypt-validation::validation.national_id_'.$this->gender->value)->translate();
        }
    }
}
