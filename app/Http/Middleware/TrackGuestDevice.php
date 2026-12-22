<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class TrackGuestDevice
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() && !$request->cookie('guest_device_id')) {
            $uuid = Str::uuid()->toString();
            // Store for 1 year (525600 minutes)
            Cookie::queue('guest_device_id', $uuid, 525600);
        }

        return $next($request);
    }
}
