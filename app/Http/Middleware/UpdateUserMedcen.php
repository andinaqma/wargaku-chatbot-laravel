<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UpdateUserMedcen
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (session()->has('status_from_medcen') == true && session()->get('res_body') <> null) {
            return $next($request);
        }
        
        // reset all session
        session()->flush();

        // redirect ke halaman login
        return redirect()->route('login');
    }
}
