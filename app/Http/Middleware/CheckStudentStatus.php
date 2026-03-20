<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckStudentStatus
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
        $user = Auth::user();

        // You can add additional checks here
        // For example, check if student account is active, has completed registration, etc.

        // Check if student has any restrictions
        if ($user && !$user->is_admin) {
            // Example: Check if student is blacklisted
            // if ($user->is_blacklisted) {
            //     Auth::logout();
            //     return redirect()->route('login')
            //         ->with('error', 'Your account has been suspended. Please contact administration.');
            // }

            // Example: Check if email is verified
            // if (!$user->hasVerifiedEmail()) {
            //     return redirect()->route('verification.notice');
            // }
        }

        return $next($request);
    }
}
