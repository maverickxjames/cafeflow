<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRestaurantOwner
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (!$user->hasAnyRole(['restaurant_owner', 'manager', 'kitchen_staff', 'waiter', 'cashier'])) {
            abort(403, 'Unauthorized. Only restaurant staff can access this dashboard.');
        }

        // Set the active restaurant in context
        $restaurant = $user->currentRestaurant();
        
        if (!$restaurant) {
            abort(403, 'You are not assigned to any restaurant.');
        }

        // Check if staff member is active (owners are always active)
        if (!$user->isRestaurantOwner() && !($restaurant->pivot->is_active ?? true)) {
            \Illuminate\Support\Facades\Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->with('error', 'Your account has been deactivated. Contact the restaurant owner.');
        }

        // If the restaurant onboarding is pending or rejected, redirect them
        if ($restaurant->status === 'pending' || $restaurant->status === 'rejected') {
            return redirect()->route('onboard.status');
        }

        app()->instance('current_restaurant', $restaurant);
        view()->share('current_restaurant', $restaurant);

        // Share user role info for sidebar rendering
        $userRole = $restaurant->pivot->role ?? 'owner';
        view()->share('user_role', $userRole);
        view()->share('is_owner', $user->isRestaurantOwner());

        // Role-based route restriction: redirect staff to their proper dashboards
        $currentPath = $request->path();

        // Routes that all staff can access
        $sharedRoutes = ['owner/orders', 'owner/kot'];

        if ($user->hasRole('kitchen_staff') && str_starts_with($currentPath, 'owner/')) {
            $isShared = false;
            foreach ($sharedRoutes as $route) {
                if (str_starts_with($currentPath, $route)) {
                    $isShared = true;
                    break;
                }
            }
            if (!$isShared) {
                return redirect()->route('kitchen.dashboard', $restaurant->slug);
            }
        }

        if ($user->hasRole('waiter') && str_starts_with($currentPath, 'owner/')) {
            $isShared = false;
            foreach ($sharedRoutes as $route) {
                if (str_starts_with($currentPath, $route)) {
                    $isShared = true;
                    break;
                }
            }
            if (!$isShared) {
                return redirect()->route('waiter.dashboard');
            }
        }

        return $next($request);
    }
}
