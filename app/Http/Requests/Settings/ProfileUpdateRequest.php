<?php

namespace App\Http\Requests\Settings;

use App\Concerns\ProfileValidationRules;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class ProfileUpdateRequest extends FormRequest
{
    use ProfileValidationRules;

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $normalized = [];

        foreach (['email', 'username'] as $field) {
            if (is_string($this->input($field))) {
                $normalized[$field] = Str::lower(trim($this->input($field)));
            }
        }

        if (is_string($this->input('middle_name'))) {
            $normalized['middle_name'] = trim($this->input('middle_name'));
        } elseif ($this->input('middle_name') === null && $this->exists('middle_name')) {
            $normalized['middle_name'] = '';
        }

        if ($normalized !== []) {
            $this->merge($normalized);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return $this->profileRules($this->user()->id);
    }
}
