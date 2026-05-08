<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class ActivityLog
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        // Log aktivitas user untuk audit trail
        if (session()->has('user_id')) {
            $userType = session('user_type');
            $userId = session('user_id');
            
            // Simpan log aktivitas ke database atau file
            \DB::table('activity_logs')->insert([
                'user_type' => $userType,
                'user_id' => $userId,
                'action' => $request->method() . ' ' . $request->path(),
                'ip_address' => $request->ip(),
                'user_agent' => substr($request->userAgent(), 0, 255),
                'created_at' => now()
            ]);
        }
        
        return $next($request);
    }
}
