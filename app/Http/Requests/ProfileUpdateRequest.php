<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password; // REQUIRED: Import Laravel's modern password rule engine

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            // STRICT MODERN PASSWORD VALIDATION:
            'password' => [
                'nullable',        // Allows name/email changes without forcing a password update every time
                'confirmed',       // Must match 'password_confirmation' field on the frontend UI
                Password::min(12)   // Enforces a minimum length of 8 characters
                    ->letters()    // Requires at least one letter (a-z, A-Z)
                    ->mixedCase()  // Requires a combination of uppercase and lowercase letters
                    ->numbers()    // Requires at least one numeric digit (0-9)
                    ->symbols(),   // Requires at least one special security character (!@#$%^&*)
            ],
        ];
    }
}