<?php

namespace App\Validation;

class Validator
{
    private array $errors = [];

    public function validate(
        array $data,
        array $rules
    ): array {

        $this->errors = [];

        foreach ($rules as $field => $fieldRules) {

            $value = trim($data[$field] ?? '');

            foreach ($fieldRules as $rule) {

                // REQUIRED
                if ($rule === 'required' && $value === '') {
                    $this->errors[$field][] =
                        ucfirst($field) . ' is required';
                }

                // EMAIL
                if (
                    $rule === 'email' &&
                    !empty($value) &&
                    !filter_var($value, FILTER_VALIDATE_EMAIL)
                ) {
                    $this->errors[$field][] =
                        'Invalid email format';
                }

                // MIN
                if (str_starts_with($rule, 'min:')) {

                    $min = (int) explode(':', $rule)[1];

                    if (strlen($value) < $min) {
                        $this->errors[$field][] =
                            ucfirst($field) .
                            " must be at least {$min} characters";
                    }
                }

                // MAX
                if (str_starts_with($rule, 'max:')) {

                    $max = (int) explode(':', $rule)[1];

                    if (strlen($value) > $max) {
                        $this->errors[$field][] =
                            ucfirst($field) .
                            " may not exceed {$max} characters";
                    }
                }
            }
        }

        return [
            'success' => empty($this->errors),
            'errors'  => $this->errors
        ];
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
