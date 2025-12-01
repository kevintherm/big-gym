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
            'phone' => ['required', 'string', 'regex:/^\+?[0-9]{10,15}$/', 'max:255', Rule::unique(User::class)],
            'birthday' => ['required', 'date'],
            'address' => ['required', 'string', 'max:500'],
            'gender' => ['required', 'in:Pria,Wanita'],
            'password' => $this->passwordRules(),
        ])->validate();

        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'phone' => $input['phone'],
            'birthday' => $input['birthday'],
            'address' => $input['address'],
            'gender' => $input['gender'],
            'password' => $input['password'],
        ]);
    }
}
