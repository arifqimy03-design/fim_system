<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $role = strtolower((string) $user->role);
        $status = strtolower((string) $user->status);

        if ($role !== 'admin' || $status !== 'approved') {
            abort(403, 'Unauthorized: Admin access only.');
        }

        return $next($request);
    }
}