<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnableMultipleTabSessions
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Generate unique tab ID jika belum ada
        $tabId = $request->cookie('SYBOOK_TAB_ID');
        
        if (!$tabId) {
            // Format: timestamp_random_string
            $tabId = 'tab_' . bin2hex(random_bytes(16));
            
            // Set cookie yang persist selama session
            \Cookie::queue('SYBOOK_TAB_ID', $tabId, 0, null, null, false, false);
        }

        // Simpan tab ID di request untuk diakses di controllers
        $request->attributes->set('tab_id', $tabId);

        // Simpan tab ID di session untuk persistent access
        $request->session()->put('tab_id', $tabId);

        // Return response
        $response = $next($request);

        // Add header untuk client-side tracking
        $response->header('X-Tab-ID', $tabId);

        return $response;
    }
}
