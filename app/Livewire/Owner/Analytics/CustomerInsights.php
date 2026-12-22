<?php

namespace App\Livewire\Owner\Analytics;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

#[Layout('layouts.owner')]
class CustomerInsights extends Component
{
    public $period = '30';

    public function render()
    {
        $restaurant = auth()->user()->currentRestaurant();
        $restaurantId = $restaurant->id;

        $endDate = Carbon::now()->endOfDay();
        if ($this->period === 'today') {
            $startDate = Carbon::now()->startOfDay();
        } elseif ($this->period === 'yesterday') {
            $startDate = Carbon::now()->subDay()->startOfDay();
            $endDate = Carbon::now()->subDay()->endOfDay();
        } else {
            $startDate = Carbon::now()->subDays((int)$this->period - 1)->startOfDay();
        }

        // Total customers
        $totalCustomers = Customer::where('restaurant_id', $restaurantId)->count();

        // New customers in period
        $newCustomers = Customer::where('restaurant_id', $restaurantId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        // Repeat customers (visit_count >= 2)
        $repeatCustomers = Customer::where('restaurant_id', $restaurantId)
            ->where('visit_count', '>=', 2)
            ->count();

        $repeatRate = $totalCustomers > 0 ? round(($repeatCustomers / $totalCustomers) * 100, 1) : 0;

        // Average spending per customer
        $avgSpending = Customer::where('restaurant_id', $restaurantId)
            ->where('total_spent', '>', 0)
            ->avg('total_spent') ?? 0;

        // Segment breakdown
        $segments = Customer::where('restaurant_id', $restaurantId)
            ->select(
                DB::raw("SUM(CASE WHEN visit_count >= 10 THEN 1 ELSE 0 END) as vip"),
                DB::raw("SUM(CASE WHEN visit_count >= 5 AND visit_count < 10 THEN 1 ELSE 0 END) as regular"),
                DB::raw("SUM(CASE WHEN visit_count >= 2 AND visit_count < 5 THEN 1 ELSE 0 END) as returning_c"),
                DB::raw("SUM(CASE WHEN visit_count < 2 THEN 1 ELSE 0 END) as new_c")
            )->first();

        // Top 10 customers by spending
        $topCustomers = Customer::where('restaurant_id', $restaurantId)
            ->where('total_spent', '>', 0)
            ->orderByDesc('total_spent')
            ->limit(10)
            ->get();

        // Recent customers
        $recentCustomers = Customer::where('restaurant_id', $restaurantId)
            ->orderByDesc('last_visit_at')
            ->limit(5)
            ->get();

        return view('livewire.owner.analytics.customer-insights', [
            'totalCustomers' => $totalCustomers,
            'newCustomers' => $newCustomers,
            'repeatRate' => $repeatRate,
            'avgSpending' => $avgSpending,
            'segments' => $segments,
            'topCustomers' => $topCustomers,
            'recentCustomers' => $recentCustomers,
        ]);
    }
}
