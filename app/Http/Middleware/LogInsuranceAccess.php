<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Log;

class LogInsuranceAccess
{
    public function handle($request, Closure $next)
    {
        $startTime = microtime(true);
        
        $response = $next($request);
        
        $duration = microtime(true) - $startTime;
        
        Log::channel('insurance')->info('Insurance page access', [
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'user_id' => \Illuminate\Support\Facades\Auth::check() ? \Illuminate\Support\Facades\Auth::id() : null,
            'duration' => round($duration * 1000, 2) . 'ms',
            'status' => $response->status(),
            'ip' => $request->ip()
        ]);

        return $response;
    }
}