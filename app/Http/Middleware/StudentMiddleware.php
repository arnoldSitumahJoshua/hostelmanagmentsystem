<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Please login to access the student dashboard.');
        }

        $user = Auth::user();

        // Check if user exists and has is_admin property
        if (!isset($user->is_admin)) {
            Auth::logout();
            return redirect()->route('login')
                ->with('error', 'Invalid user account. Please contact support.');
        }

        // Check if user is not an admin (student)
        if ($user->is_admin) {
            Auth::logout();
            return redirect()->route('login')
                ->with('error', 'Admin accounts cannot access student area. Please login with student credentials.');
        }

        return $next($request);
    }
}
