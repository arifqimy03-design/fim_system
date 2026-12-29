<?php

use App\Http\Controllers\Admin\WatchdogControlController;
use App\Http\Controllers\Auth\TwoFactorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DualVerificationController;
use App\Http\Controllers\MonitoredTargetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegistrationApprovalController;
use App\Http\Controllers\UserManagementController;
use App\Http\Middleware\AdminOnly;
use App\Http\Middleware\EnforcePageSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Guest registration + signed email verification + 2FA modal endpoints
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegistrationApprovalController::class, 'create'])->name('register');
    Route::post('/register', [RegistrationApprovalController::class, 'store'])->name('register.store');

    Route::post('/two-factor-challenge', [TwoFactorController::class, 'store'])
        ->middleware('throttle:2fa-verify')
        ->name('2fa.verify');

    Route::post('/two-factor-challenge/resend', [TwoFactorController::class, 'resend'])
        ->middleware('throttle:2fa-resend')
        ->name('2fa.resend');

    Route::post('/two-factor-challenge/cancel', [TwoFactorController::class, 'cancel'])
        ->name('2fa.cancel');
});

Route::get('/email/verify/{id}/{hash}', [RegistrationApprovalController::class, 'verifyEmail'])
    ->middleware(['signed', 'throttle:6,1'])
    ->name('verification.verify');

// Authenticated users waiting for email verification or Admin role approval
Route::middleware(['auth', EnforcePageSession::class])->group(function () {
    // Sent by the browser when a page is closed (handled by EnforcePageSession)
    Route::post('/session/closed', function () {
        return response()->noContent();
    })->name('session.closed');

    Route::get('/session/status', function (Request $request) {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'active' => false,
                'redirect_url' => route('login'),
            ]);
        }

        $user->refresh();
        $status = strtolower((string) $user->status);

        if (in_array($status, ['suspended', 'rejected'], true)) {
            return response()->json([
                'active' => false,
                'status' => $status,
                'redirect_url' => route('login'),
            ]);
        }

        return response()->json([
            'active' => true,
            'status' => $status,
        ]);
    })->name('session.status');

    Route::get('/pending-approval', [RegistrationApprovalController::class, 'pendingApproval'])
        ->name('pending.approval');
    Route::get('/pending-approval/status', [RegistrationApprovalController::class, 'approvalStatus'])
        ->name('pending.approval.status');
});

// Authenticated + Approved users only (Admin & Staff scoped access)
Route::middleware(['auth', EnforcePageSession::class, 'approved'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/analytics', [DashboardController::class, 'analytics'])->name('analytics');

    Route::middleware(AdminOnly::class)->group(function () {
        Route::prefix('fim/targets')->name('fim.targets.')->group(function () {
            Route::get('/', [MonitoredTargetController::class, 'index'])->name('index');
            Route::get('/pick-file', [MonitoredTargetController::class, 'pickFile'])->name('pick-file');
            Route::get('/pick-folder', [MonitoredTargetController::class, 'pickFolder'])->name('pick-folder');
            Route::post('/', [MonitoredTargetController::class, 'store'])->name('store');
            Route::post('/bulk', [MonitoredTargetController::class, 'bulk'])->name('bulk');
            Route::patch('/{target}/control', [MonitoredTargetController::class, 'control'])->name('control');
            Route::delete('/{target}', [MonitoredTargetController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('admin')->name('admin.')->group(function () {
            Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
            Route::get('/users/suggest', [UserManagementController::class, 'suggest'])->name('users.suggest');
            Route::patch('/users/{user}/status', [UserManagementController::class, 'updateStatus'])->name('users.updateStatus');

            Route::post('/dual-verification', [DualVerificationController::class, 'update'])->name('dual.update');

            Route::prefix('watchdog')->name('watchdog.')->group(function () {
                Route::get('/status', [WatchdogControlController::class, 'status'])->name('status');
                Route::post('/start', [WatchdogControlController::class, 'start'])->name('start');
                Route::post('/stop', [WatchdogControlController::class, 'stop'])->name('stop');
            });
        });
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';