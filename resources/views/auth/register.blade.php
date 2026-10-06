<x-guest-layout>
    <form method="POST" action="{{ route('register') }}"
          x-data="{ 
              password: '', 
              password_confirmation: '',
              get hasMinLength() { return this.password.length >= 12 },
              get hasMixedCase() { return /[a-z]/.test(this.password) && /[A-Z]/.test(this.password) },
              get hasNumber() { return /[0-9]/.test(this.password) },
              get hasSymbol() { return /[^a-zA-Z0-9]/.test(this.password) }
          }">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password"
                            x-model="password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />

            <div class="mt-3 p-3 bg-gray-50 text-gray-700 rounded-lg border border-gray-200 text-xs space-y-2 select-none">
                <p class="font-bold text-gray-900 mb-1">Password Requirements:</p>
                
                <div class="flex items-center gap-1.5 font-medium">
                    <span x-show="hasMinLength" class="text-green-600 flex items-center gap-1" x-cloak>
                        <span class="font-bold">✔</span> At least 12 characters
                    </span>
                    <span x-show="!hasMinLength" class="text-red-500 flex items-center gap-1">
                        <span class="font-bold">✘</span> At least 12 characters
                    </span>
                </div>

                <div class="flex items-center gap-1.5 font-medium">
                    <span x-show="hasMixedCase" class="text-green-600 flex items-center gap-1" x-cloak>
                        <span class="font-bold">✔</span> Uppercase & lowercase letters
                    </span>
                    <span x-show="!hasMixedCase" class="text-red-500 flex items-center gap-1">
                        <span class="font-bold">✘</span> Uppercase & lowercase letters
                    </span>
                </div>

                <div class="flex items-center gap-1.5 font-medium">
                    <span x-show="hasNumber" class="text-green-600 flex items-center gap-1" x-cloak>
                        <span class="font-bold">✔</span> At least one number (0-9)
                    </span>
                    <span x-show="!hasNumber" class="text-red-500 flex items-center gap-1">
                        <span class="font-bold">✘</span> At least one number (0-9)
                    </span>
                </div>

                <div class="flex items-center gap-1.5 font-medium">
                    <span x-show="hasSymbol" class="text-green-600 flex items-center gap-1" x-cloak>
                        <span class="font-bold">✔</span> At least one special character (!@#$)
                    </span>
                    <span x-show="!hasSymbol" class="text-red-500 flex items-center gap-1">
                        <span class="font-bold">✘</span> At least one special character (!@#$)
                    </span>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <div class="relative mt-1">
                <x-text-input id="password_confirmation" class="block w-full text-gray-900"
                                type="password"
                                name="password_confirmation" required autocomplete="new-password"
                                x-model="password_confirmation" />
            </div>

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>