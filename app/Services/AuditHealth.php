<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/** Reads the Dual Verification switch and the health report of identity_helper.py. */
class AuditHealth
{
    private const STALE_SECONDS = 30;

    public function status(): array
    {
        $settings = DB::table('system_settings')
            ->whereIn('setting_key', ['dual_verification', 'audit_health'])
            ->pluck('setting_value', 'setting_key');

        $report = json_decode((string) ($settings['audit_health'] ?? ''), true);

        if (!is_array($report) || !isset($report['at'])) {
            $healthy = false;
            $problem = 'The identity helper has never reported.';
        } elseif (time() - (int) $report['at'] > self::STALE_SECONDS) {
            $healthy = false;
            $problem = 'The identity helper is not running.';
        } else {
            $healthy = (bool) ($report['ok'] ?? false);
            $problem = $healthy ? '' : (string) ($report['problem'] ?? 'Unknown problem.');
        }

        return [
            'on' => strtolower((string) ($settings['dual_verification'] ?? 'off')) === 'on',
            'healthy' => $healthy,
            'problem' => $problem,
        ];
    }
}