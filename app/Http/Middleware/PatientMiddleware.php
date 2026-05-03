<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 

class PatientMiddleware
{
    public function handle(Request $request, Closure $next): mixed
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->role !== 'patient') {
            return redirect()->route('dashboard')
                             ->with('error', '⛔ Access denied. Patients only.');
        }

        return $next($request);
    }
}