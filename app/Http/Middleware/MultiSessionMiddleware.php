<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MultiSessionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Generate session ID berdasarkan user agent dan IP
        // Ini memungkinkan multiple session per browser
        $sessionId = $request->cookie('MULTI_SESSION_ID');
        
        if (!$sessionId) {
            $sessionId = bin2hex(random_bytes(16));
            \Cookie::queue('MULTI_SESSION_ID', $sessionId, 525600); // 1 tahun
        }
        
        // Simpan session ID untuk digunakan di berbagai tempat
        $request->attributes->set('multi_session_id', $sessionId);
        
        return $next($request);
    }
}
