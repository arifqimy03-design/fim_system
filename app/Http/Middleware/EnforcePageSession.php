<?php

namespace App\Http\Middleware;

use App\Services\FimSessionTracker;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Signs the user out, so the next visit needs password + OTP again, when
 * every FIM page has been closed. An open page is never signed out for being unused.
 * Open pages are detected by the 3-second session.status ping of the layout.
 */
class EnforcePageSession
{
    /** Seconds allowed between "page closed" and the next request (page to page navigation, refresh). */
    private const CLOSED_GRACE_SECONDS = 15;

    /** Safety net when the browser could not report the close. Hidden tabs may only ping once a minute. */
    private const IDLE_LIMIT_SECONDS = 150;

    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        // Accounts still waiting for approval keep their normal behaviour
        if (!$user || strtolower((string) $user->status) !== 'approved') {
            return $next($request);
        }

        $session = $request->session();
        $now = time();

        // When the browser last asked this server for anything in this session
        $lastRequest = $session->get('page.request_at');
        $session->put('page.request_at', $now);

        if ($request->routeIs('session.closed')) {
            $session->put('page.closed_at', $now);

            return response()->noContent();
        }

        $closedAt = $session->get('page.closed_at');
        $seenAt = $session->get('page.seen_at');

        // Really closed = a close was reported AND the browser has been silent since.
        // Fast repeated refresh keeps sending requests, even when the server answers them late.
        $pageWasClosed = $closedAt && ($now - $closedAt) > self::CLOSED_GRACE_SECONDS
            && (!$lastRequest || ($now - $lastRequest) > self::CLOSED_GRACE_SECONDS);
        $idleTooLong = $seenAt && ($now - $seenAt) > self::IDLE_LIMIT_SECONDS;

        if (Auth::viaRemember() || $pageWasClosed || $idleTooLong) {
            app(FimSessionTracker::class)->end($request, $pageWasClosed || $idleTooLong ? 'page_closed' : 'remember_cookie');
            $this->signOut($session);

            if ($request->routeIs('session.status') || $request->expectsJson()) {
                return response()->json(['active' => false, 'redirect_url' => route('login')]);
            }

            return redirect()->route('login');
        }

        $session->forget('page.closed_at');

        app(FimSessionTracker::class)->touch($request);

        $response = $next($request);

        // Time is taken after the request, so a long action (e.g. file picker) does not count as idle
        if ($request->hasSession() && Auth::check()) {
            $request->session()->put('page.seen_at', time());
        }

        return $this->addPageScript($request, $response);
    }

    private function signOut($session): void
    {
        Auth::guard('web')->logout();
        $session->invalidate();
        $session->regenerateToken();
    }

    /** Adds a small script to HTML pages: reports page close. */
    private function addPageScript(Request $request, $response)
    {
        if (!$response instanceof \Illuminate\Http\Response || !Auth::check()) {
            return $response;
        }

        $html = (string) $response->getContent();
        $position = strripos($html, '</body>');

        if ($position === false) {
            return $response;
        }

        $config = json_encode([
            'url' => route('session.closed'),
            'token' => csrf_token(),
        ], JSON_HEX_TAG);

        $script = <<<'JS'
<script>
(function (cfg) {
    window.addEventListener('pagehide', function () {
        var data = new FormData();
        data.append('_token', cfg.token);
        navigator.sendBeacon(cfg.url, data);
    });
})(__CONFIG__);
</script>

JS;

        $response->setContent(substr_replace($html, str_replace('__CONFIG__', $config, $script), $position, 0));

        return $response;
    }
}
