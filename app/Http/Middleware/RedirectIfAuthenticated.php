<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  ...$guards
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::user();

                // Check if user exists
                if (!$user) {
                    return $next($request);
                }

                // Redirect based on user type
                if (isset($user->is_admin) && $user->is_admin) {
                    // Check if route exists before redirecting
                    if (route('admin.dashboard', [], false)) {
                        return redirect()->route('admin.dashboard');
                    }
                    return redirect('/admin/dashboard');
                }

                if (isset($user->is_admin) && !$user->is_admin) {
                    // Check if route exists before redirecting
                    if (route('student.dashboard', [], false)) {
                        return redirect()->route('student.dashboard');
                    }
                    return redirect('/student/dashboard');
                }
            }
        }

        return $next($request);
    }
}
