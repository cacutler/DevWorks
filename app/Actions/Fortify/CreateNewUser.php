<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\User;
use App\UserRole;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        $input['email'] = Str::lower(trim($input['email'] ?? ''));
        $input['username'] = Str::lower(trim($input['username'] ?? ''));
        $input['middle_name'] = trim($input['middle_name'] ?? '');

        $validated = Validator::make($input, [
            ...$this->profileRules(),
            'role' => ['required', Rule::in([UserRole::CLIENT->value, UserRole::SOFTWARE_DEVELOPER->value])],
            'password' => $this->passwordRules(),
        ])->validate();

        return User::create([
            ...$validated,
            'password' => $validated['password'],
        ]);
    }
}
