<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Two-Factor Authentication — {{ config('app.name', 'File Integrity Monitoring') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-sans text-gray-900 antialiased bg-gray-100 min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
    <div class="w-full sm:max-w-md mt-6 px-6 py-5 bg-white shadow-md overflow-hidden sm:rounded-lg">
        <div class="mb-4 text-sm text-gray-600">
            Enter the 6-digit verification code sent to your email address. The code expires in 5 minutes.
        </div>

        @if (session('status'))
            <div class="mb-4 text-sm font-medium text-emerald-700">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('2fa.verify') }}">
            @csrf

            <div>
                <x-input-label for="code" :value="__('6-Digit OTP Code')" />
                <x-text-input
                    id="code"
                    class="block mt-1 w-full tracking-widest text-center text-lg font-semibold"
                    type="text"
                    name="code"
                    inputmode="numeric"
                    maxlength="6"
                    required
                    autofocus
                    autocomplete="one-time-code"
                />
                <x-input-error :messages="$errors->get('code')" class="mt-2" />
            </div>

            <div class="flex items-center justify-between mt-4">
                <button
                    type="submit"
                    form="resend2faForm"
                    class="text-xs font-semibold text-indigo-600 hover:text-indigo-700"
                >
                    Resend Code
                </button>

                <x-primary-button>
                    {{ __('Verify & Sign In') }}
                </x-primary-button>
            </div>
        </form>

        <form id="resend2faForm" method="POST" action="{{ route('2fa.resend') }}" class="hidden">
            @csrf
        </form>
    </div>
</body>
</html>