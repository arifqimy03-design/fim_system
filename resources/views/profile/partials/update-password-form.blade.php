<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6"
          x-data="{ password: '', password_confirmation: '' }">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" :value="__('Current Password')" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password" :value="__('New Password')" />
            <div class="relative mt-1 flex items-center">
                <x-text-input id="update_password_password" 
                              name="password" 
                              type="password" 
                              class="block w-full pr-10" 
                              autocomplete="new-password"
                              x-model="password" /> </div>
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" />
            
            <div class="relative mt-1 flex items-center">
                <x-text-input id="update_password_password_confirmation" 
                              name="password_confirmation" 
                              type="password" 
                              class="block w-full pr-24" 
                              autocomplete="new-password"
                              x-model="password_confirmation" /> <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-xs font-bold tracking-wide select-none">
                    
                    <span x-show="password.length > 0 && password_confirmation.length > 0 && password === password_confirmation" 
                          class="bg-green-100 text-green-700 px-2 py-1 rounded-md flex items-center gap-1 border border-green-200" 
                          x-cloak>
                        <svg class="w-3.5 h-3.5 stroke-[3]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>MATCH</span>
                    </span>

                    <span x-show="password_confirmation.length > 0 && password !== password_confirmation" 
                          class="bg-red-100 text-red-700 px-2 py-1 rounded-md flex items-center gap-1 border border-red-200" 
                          x-cloak>
                        <svg class="w-3.5 h-3.5 stroke-[3]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        <span>MISMATCH</span>
                    </span>
                    
                </div>
            </div>
            
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>