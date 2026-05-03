<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LogActivityMiddleware
{
    public function handle(Request $request, Closure $next): mixed
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        Log::channel('daily')->info('Hospital Activity', [
            'user'   => Auth::id() ? Auth::user()->name . ' (' . Auth::user()->role . ')' : 'Guest',
            'url'    => $request->fullUrl(),
            'method' => $request->method(),
            'ip'     => $request->ip(),
            'status' => $response->getStatusCode(),
            'time'   => now()->toDateTimeString(),
        ]);
    }
}