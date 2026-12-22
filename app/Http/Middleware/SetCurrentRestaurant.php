<?php

namespace App\Http\Middleware;

use App\Models\Restaurant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetCurrentRestaurant
{
    public function handle(Request $request, Closure $next): Response
    {
        $slug = $request->route('restaurant_slug');

        if ($slug) {
            $restaurant = Restaurant::where('slug', $slug)->where('is_active', true)->first();

            if (!$restaurant) {
                abort(404, 'Restaurant not found.');
            }

            app()->instance('current_restaurant', $restaurant);
            view()->share('restaurant', $restaurant);
        }

        return $next($request);
    }
}
