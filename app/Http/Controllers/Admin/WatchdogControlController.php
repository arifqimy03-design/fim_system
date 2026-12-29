<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\WatchdogProcessService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WatchdogControlController extends Controller
{
    public function __construct(private readonly WatchdogProcessService $watchdogService)
    {
    }

    public function status(): JsonResponse
    {
        return response()->json($this->watchdogService->status());
    }

    public function start(Request $request): RedirectResponse
    {
        $admin = $request->user();
        $result = $this->watchdogService->start($admin, (string) $request->ip());

        return $result['ok']
            ? back()->with('status', $result['message'])
            : back()->withErrors(['watchdog' => $result['message']]);
    }

    public function stop(Request $request): RedirectResponse
    {
        $admin = $request->user();
        $result = $this->watchdogService->stop($admin, (string) $request->ip());

        return $result['ok']
            ? back()->with('status', $result['message'])
            : back()->withErrors(['watchdog' => $result['message']]);
    }
}
