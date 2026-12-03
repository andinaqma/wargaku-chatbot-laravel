<?php

namespace App\Http\Middleware;

use App\Models\Visitor;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VisitorLogger
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $agent = new \Jenssegers\Agent\Agent();
        // Log pengunjung ke database
        // Visitor::create([
        //     'ip_address' => $request->ip(),
        //     'visited_at' => Carbon::now()->toDateTimeString(),
        //     'url' => $request->path(),
        //     'browser' => $agent->browser(),      // Browser yang digunakan
        //     'os' => $agent->platform(),          // Sistem operasi yang digunakan
        //     'device' => $agent->device(),        // Perangkat yang digunakan
        // ]);
        // // dd($request->ip(), Carbon::now()->toDateTimeString(), $request->path(), $agent->browser(), $agent->platform(), $agent->device());
        return $next($request);
    }
}
