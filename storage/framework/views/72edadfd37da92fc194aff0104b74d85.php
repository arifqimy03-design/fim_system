<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title><?php echo e(config('app.name', 'FIM Dashboard')); ?></title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
        <?php echo $__env->yieldPushContent('head'); ?>
    </head>
    <body class="font-sans antialiased bg-slate-50 text-slate-900">
        <div class="min-h-screen bg-slate-50">
            <?php echo $__env->make('layouts.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <!-- Page Heading -->
            <?php if(isset($header)): ?>
                <header class="bg-white border-b border-slate-200">
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                        <?php echo e($header); ?>

                    </div>
                </header>
            <?php endif; ?>

            <!-- Page Content -->
            <main>
                <?php echo e($slot); ?>

            </main>
        </div>

        <?php echo $__env->yieldPushContent('scripts'); ?>

        <script>
            (function () {
                const statusUrl = "<?php echo e(route('session.status')); ?>";
                const loginUrl = "<?php echo e(route('login')); ?>";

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
<?php /**PATH C:\Users\arifq\fim_dashboard\resources\views/layouts/app.blade.php ENDPATH**/ ?>