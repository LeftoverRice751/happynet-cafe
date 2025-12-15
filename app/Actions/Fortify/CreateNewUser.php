<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],
            'role' => ['required', 'string', Rule::in(['staff', 'manager', 'supervisor'])],
            'password' => $this->passwordRules(),
        ])->validate();

        // Limit manager and supervisor roles to 1 user each
        $role = $input['role'];
        if (in_array($role, ['manager', 'supervisor'])) {
            $existingCount = User::where('role', $role)->count();
            if ($existingCount >= 1) {
                $roleName = ucfirst($role);
                Validator::make([], [])->after(function ($validator) use ($roleName) {
                    $validator->errors()->add('role', "A {$roleName} account already exists. Only one {$roleName} is allowed.");
                })->validate();
            }
        }

        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'role' => $input['role'],
            'password' => $input['password'],
        ]);
    }
}
