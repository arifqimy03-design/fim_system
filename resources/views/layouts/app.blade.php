<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'FIM Dashboard') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('head')
    </head>
    <body class="font-sans antialiased bg-slate-50 text-slate-900">
        <div class="min-h-screen bg-slate-50">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white border-b border-slate-200">
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        @stack('scripts')

        <script>
            (function () {
                const statusUrl = "{{ route('session.status') }}";
                const loginUrl = "{{ route('login') }}";

                async function checkActiveAccountStatus() {
                    try {
                        const res = await fetch(statusUrl, {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            cache: 'no-store'
                        });

                        if (res.status === 401 || res.status === 419) {
                            window.location.href = loginUrl;
                            return;
                        }

                        if (!res.ok) return;

                        const data = await res.json();
                        if (data && data.active === false) {
                            window.location.href = data.redirect_url || loginUrl;
                        }
                    } catch (e) {
                        // Ignore transient network hiccups
                    }
                }

                setInterval(checkActiveAccountStatus, 3000);
                document.addEventListener('visibilitychange', () => {
                    if (!document.hidden) {
                        checkActiveAccountStatus();
                    }
                });
            })();
        </script>
    </body>
</html>
