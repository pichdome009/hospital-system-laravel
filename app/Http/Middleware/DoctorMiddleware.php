<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorMiddleware
{
    public function handle(Request $request, Closure $next): mixed
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (!in_array(Auth::user()->role, ['doctor', 'admin'])) {
            return redirect()->route('dashboard')
                             ->with('error', '⛔ Access denied. Doctors only.');
        }

        return $next($request);
    }
}