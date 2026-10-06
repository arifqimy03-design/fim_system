<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password; // <-- Required for password complexity validation

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Global Strict Password Validation Standard
        Password::defaults(function () {
            return Password::min(12)
                ->letters()       // Rejects numbers-only sequences (e.g., 12345678)
                ->mixedCase()     // Requires both uppercase and lowercase letters
                ->numbers()       // Requires at least one numeric digit
                ->symbols();      // Requires at least one special character (!@#$%^&*)
        });
    }
}