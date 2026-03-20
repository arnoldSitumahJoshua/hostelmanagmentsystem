<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckAdminStatus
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

        // Additional admin-specific checks
        if ($user && $user->is_admin) {
            // Check if admin account is active
            // if (!$user->is_active) {
            //     Auth::logout();
            //     return redirect()->route('admin.login')
            //         ->with('error', 'Your admin account has been deactivated.');
            // }

            // Log admin actions for audit trail (optional)
            // $this->logAdminAction($request);
        }

        return $next($request);
    }

    /**
     * Log admin actions for audit trail
     */
    private function logAdminAction($request)
    {
        $log = [
            'admin_id' => Auth::id(),
            'admin_name' => Auth::user()->name,
            'route' => $request->route()->getName(),
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'ip' => $request->ip(),
            'timestamp' => now(),
        ];

        // You can save this to a database table or log file
        // \Log::channel('admin_actions')->info('Admin Action', $log);

        // Or store in database if you have an admin_logs table
        // \App\Models\AdminLog::create($log);
    }
}
