<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRestaurantFeature
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $feature): Response
    {
        $user = auth()->user();
        if (!$user) {
            abort(403);
        }

        $restaurant = $user->currentRestaurant();
        if (!$restaurant || !$restaurant->hasFeature($feature)) {
            return redirect()->route('owner.upgrade')->with('error', 'Your current plan does not include this feature.');
        }

        return $next($request);
    }
}
