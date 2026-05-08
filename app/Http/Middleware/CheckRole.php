<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role (admin, member)
     * @return mixed
     */
    public function handle($request, Closure $next, $role)
    {
        if (!session()->has('user_type')) {
            return redirect('/')->with('error', 'Silakan login terlebih dahulu');
        }

        if (session('user_type') !== $role) {
            abort(403, 'Unauthorized access');
        }

        return $next($request);
    }
}
