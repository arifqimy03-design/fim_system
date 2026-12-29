<?php

namespace App\Providers;

use App\Models\User;
use App\Policies\AuditLogPolicy;
use App\Policies\MonitoredTargetPolicy;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Password::defaults(function () {
            return Password::min(12)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols();
        });

        Gate::define('view-system-analytics', fn (User $user) => (new AuditLogPolicy())->viewSystemWide($user));
        Gate::define('manage-critical-files', fn (User $user) => (new MonitoredTargetPolicy())->manageCritical($user));
        Gate::define('view-forensic-details', fn (User $user, object $log) => (new AuditLogPolicy())->viewForensics($user, $log));
        Gate::define('export-fim-report', fn (User $user, string $scope = 'scoped') => (new AuditLogPolicy())->exportReport($user, $scope));
        Gate::define('manage-fim-monitoring', function (User $user): bool {
            return strtolower((string) $user->role) === 'admin'
                && strtolower((string) $user->status) === 'approved';
        });

        RateLimiter::for('2fa-verify', function (Request $request) {
            $twoFactor = $request->session()->get('2fa');
            $key = is_array($twoFactor) && !empty($twoFactor['user_id'])
                ? 'user:' . $twoFactor['user_id']
                : 'ip:' . $request->ip();

            return Limit::perMinute(10)->by('2fa-verify:' . $key);
        });

        RateLimiter::for('2fa-resend', function (Request $request) {
            $twoFactor = $request->session()->get('2fa');
            $key = is_array($twoFactor) && !empty($twoFactor['user_id'])
                ? 'user:' . $twoFactor['user_id']
                : 'ip:' . $request->ip();

            return Limit::perMinute(3)->by('2fa-resend:' . $key);
        });

        Event::listen(Login::class, function (Login $event): void {
            $user = $event->user;
            if (!$user || !DB::getSchemaBuilder()->hasTable('system_settings')) {
                return;
            }

            $payload = json_encode([
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
                'role' => strtolower((string) ($user->role ?? 'staff')),
                'logged_in_at' => now()->toDateTimeString(),
            ]);

            DB::table('system_settings')->updateOrInsert(
                ['setting_key' => 'active_fim_user'],
                ['setting_value' => $payload]
            );
        });

        Event::listen(Logout::class, function (): void {
            if (!DB::getSchemaBuilder()->hasTable('system_settings')) {
                return;
            }

            DB::table('system_settings')->updateOrInsert(
                ['setting_key' => 'active_fim_user'],
                ['setting_value' => null]
            );
        });
    }
}
