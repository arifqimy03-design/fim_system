<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

/**
 * One row in fim_sessions for every dashboard login, with the Windows account
 * that runs the browser. Several people can be signed in at the same time.
 */
class FimSessionTracker
{
    private const HELPER_URL = 'http://127.0.0.1:8765/owner';

    /** How often to try again while the Windows account is still unknown. */
    private const RETRY_SECONDS = 20;

    public function touch(Request $request): void
    {
        try {
            $session = $request->session();
            $userId = (int) $request->user()->id;
            $rowId = $session->get('fim.session_id');
            $row = $rowId ? DB::table('fim_sessions')->where('id', $rowId)->first() : null;

            if (!$row || $row->ended_at !== null || (int) $row->user_id !== $userId) {
                $rowId = DB::table('fim_sessions')->insertGetId([
                    'user_id' => $userId,
                    'windows_account' => $this->windowsAccount($request),
                    'started_at' => now(),
                    'last_seen_at' => now(),
                ]);
                $session->put('fim.session_id', $rowId);
                $session->put('fim.lookup_at', time());

                return;
            }

            $update = ['last_seen_at' => now()];

            if ($row->windows_account === null && time() - (int) $session->get('fim.lookup_at', 0) >= self::RETRY_SECONDS) {
                $session->put('fim.lookup_at', time());
                $account = $this->windowsAccount($request);
                if ($account !== null) {
                    $update['windows_account'] = $account;
                }
            }

            DB::table('fim_sessions')->where('id', $rowId)->update($update);
        } catch (\Throwable $e) {
            // Tracking must never break the dashboard
            report($e);
        }
    }

    public function end(Request $request, string $reason): void
    {
        try {
            $rowId = $request->hasSession() ? $request->session()->get('fim.session_id') : null;

            if ($rowId) {
                DB::table('fim_sessions')->where('id', $rowId)->whereNull('ended_at')
                    ->update(['ended_at' => now(), 'end_reason' => $reason]);
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /** Asks the Administrator helper which Windows account owns the browser connection. */
    private function windowsAccount(Request $request): ?string
    {
        $port = (int) $request->server('REMOTE_PORT');

        if ($port <= 0 || !in_array($request->server('REMOTE_ADDR'), ['127.0.0.1', '::1'], true)) {
            return null;
        }

        try {
            $nonce = bin2hex(random_bytes(12));
            $answer = Http::connectTimeout(1)->timeout(4)
                ->get(self::HELPER_URL, ['port' => $port, 'nonce' => $nonce])
                ->json();

            $account = strtolower((string) ($answer['account'] ?? ''));

            if ($account === '') {
                return null;
            }

            // The answer must be signed with this application's key, so a fake helper is ignored
            $expected = hash_hmac('sha256', "{$nonce}|{$port}|{$account}", (string) config('app.key'));

            return hash_equals($expected, (string) ($answer['signature'] ?? '')) ? $account : null;
        } catch (\Throwable $e) {
            return null; // Helper not running: the account stays unknown
        }
    }
}