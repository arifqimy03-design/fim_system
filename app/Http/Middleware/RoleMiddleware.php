<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role  <-- Added this parameter
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. Check if the user is even logged in
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // 2. Check if the user has the required role
        // We also allow 'admin' to bypass and access everything
        if ($user->role !== $role && $user->role !== 'admin') {
            
            // If the user is logged in but has NO role or WRONG role, 
            // this is our "unauthorized user" handling.
            abort(403, 'Unauthorized. You do not have ' . $role . ' permissions.');
        }

        return $next($request);
    }
}