<?php

namespace App\Http\Controllers;

use App\Services\AuditHealth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DualVerificationController extends Controller
{
    /** Admin only (route is inside the AdminOnly group). Every change is logged. */
    public function update(Request $request, AuditHealth $health): RedirectResponse
    {
        $mode = $request->validate(['mode' => ['required', 'in:on,off']])['mode'];

        if ($mode === 'on' && !$health->status()['healthy']) {
            return back()->with('dv_error', 'Cannot switch on: ' . $health->status()['problem']);
        }

        DB::table('system_settings')->updateOrInsert(
            ['setting_key' => 'dual_verification'],
            ['setting_value' => $mode]
        );

        DB::table('audit_logs')->insert([
            'file_path' => 'dual_verification',
            'access_type' => 'DUAL_VERIFICATION_' . strtoupper($mode),
            'status' => $mode === 'on' ? 'ENABLED' : 'DISABLED',
            'severity' => $mode === 'on' ? 'MEDIUM' : 'HIGH',
            'timestamp' => now(),
            'user_name' => $request->user()->name,
            'ip_address' => $request->ip(),
            'details' => $mode === 'on' ? 'Dual verification switched on.' : 'Switched off: legacy mode in use.',
            'process_name' => 'laravel',
        ]);

        return back();
    }
}