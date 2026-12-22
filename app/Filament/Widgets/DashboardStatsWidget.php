<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Restaurant;
use App\Models\Subscription;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;
    protected int | string | array $columnSpan = 'full';

    protected function getStats(): array
    {
        $restaurantId = app()->has('current_restaurant') ? app('current_restaurant')->id : null;

        if (!$restaurantId) {
            // Super Admin Panel Stats
            $totalRestaurants = Restaurant::count();
            $pendingRestaurants = Restaurant::where('status', 'pending')->count();
            
            $activeSubs = Subscription::where('status', 'active')->count();
            
            $mrr = Subscription::where('status', 'active')
                ->with('plan')
                ->get()
                ->sum(fn ($sub) => $sub->plan?->price ?? 0);
            
            $totalUsers = User::count();
            
            $todayGlobalRevenue = Order::whereDate('created_at', today())
                ->where('status', '!=', 'cancelled')
                ->sum('total');

            $todayGlobalOrders = Order::whereDate('created_at', today())->count();

            return [
                Stat::make('Total Restaurants', $totalRestaurants)
                    ->description($pendingRestaurants . ' pending approval')
                    ->descriptionIcon('heroicon-o-building-storefront')
                    ->color($pendingRestaurants > 0 ? 'warning' : 'success'),

                Stat::make('Active Subscriptions', $activeSubs)
                    ->description('Paying subscribers')
                    ->descriptionIcon('heroicon-o-arrow-path')
                    ->color('success'),

                Stat::make('Monthly Recurring Revenue', '₹' . number_format($mrr, 0))
                    ->description('Calculated MRR')
                    ->descriptionIcon('heroicon-o-currency-rupee')
                    ->color('primary'),

                Stat::make('Total Users', $totalUsers)
                    ->description('Registered accounts')
                    ->descriptionIcon('heroicon-o-users')
                    ->color('info'),

                Stat::make('Today\'s Global Sales', '₹' . number_format($todayGlobalRevenue, 0))
                    ->description($todayGlobalOrders . ' orders today')
                    ->descriptionIcon('heroicon-o-shopping-cart')
                    ->color('success'),
            ];
        }

        // Restaurant-specific Stats (for owner dashboard)
        $todayOrders = Order::where('restaurant_id', $restaurantId)
            ->whereDate('created_at', today());

        $todayRevenue = (clone $todayOrders)->where('status', '!=', 'cancelled')->sum('total');
        $todayCount = (clone $todayOrders)->count();
        $avgOrderValue = $todayCount > 0 ? round($todayRevenue / $todayCount, 2) : 0;

        $activeOrders = Order::where('restaurant_id', $restaurantId)
            ->active()->count();

        $repeatCustomers = Customer::where('restaurant_id', $restaurantId)
            ->where('visit_count', '>=', 2)->count();

        return [
            Stat::make('Today\'s Revenue', '₹' . number_format($todayRevenue, 0))
                ->description('Total earnings today')
                ->descriptionIcon('heroicon-o-currency-rupee')
                ->color('success')
                ->chart([7, 3, 4, 5, 6, 3, 5]),

            Stat::make('Today\'s Orders', $todayCount)
                ->description('Orders placed today')
                ->descriptionIcon('heroicon-o-clipboard-document-list')
                ->color('primary')
                ->chart([3, 5, 2, 7, 4, 6, 5]),

            Stat::make('Active Orders', $activeOrders)
                ->description('Currently in progress')
                ->descriptionIcon('heroicon-o-fire')
                ->color('warning'),

            Stat::make('Avg. Order Value', '₹' . number_format($avgOrderValue, 0))
                ->description('Per order average')
                ->descriptionIcon('heroicon-o-calculator')
                ->color('info'),

            Stat::make('Repeat Customers', $repeatCustomers)
                ->description('Visited 2+ times')
                ->descriptionIcon('heroicon-o-heart')
                ->color('danger'),
        ];
    }
}
