<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;
use Laravel\Fortify\Rules\Password;
use Spatie\Permission\Models\Role;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     * @return \App\Models\User
     */
    public function create(array $input): User
    {
        // Ensure roles exist before validation
        $this->ensureRolesExist();

        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => $this->passwordRules(),
            'role_preference' => ['nullable', 'string', 'in:reader,editor'],
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ])->validate();

        // Create user
        $user = User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
            'email_verified_at' => now(), // Auto-verify for regular registration
        ]);

        // Assign role based on preference, default to 'reader'
        $rolePreference = $input['role_preference'] ?? 'reader';
        
        try {
            $user->assignRole($rolePreference);
        } catch (\Exception $e) {
            // If role assignment fails, assign default reader role
            $user->assignRole('reader');
        }

        return $user;
    }

    /**
     * Ensure basic roles exist in the database
     */
    private function ensureRolesExist(): void
    {
        $roles = ['admin', 'editor', 'reader'];
        
        foreach ($roles as $roleName) {
            Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web'
            ]);
        }
    }
}