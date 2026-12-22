<?php

namespace App\Livewire\Owner\Analytics;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

#[Layout('layouts.owner')]
class RevenueReports extends Component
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

        // Summary metrics
        $totalRevenue = Order::where('restaurant_id', $restaurantId)
            ->where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('total');

        $totalOrders = Order::where('restaurant_id', $restaurantId)
            ->where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        $avgOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

        $totalTax = Order::where('restaurant_id', $restaurantId)
            ->where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('tax');

        // Sum restaurant operating expenses during this period
        $totalExpenses = \App\Models\Expense::where('restaurant_id', $restaurantId)
            ->whereBetween('expense_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->sum('amount');

        $netProfit = $totalRevenue - $totalExpenses;

        // Daily breakdown
        $dailyBreakdown = Order::where('restaurant_id', $restaurantId)
            ->where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as orders'),
                DB::raw('SUM(total) as revenue'),
                DB::raw('AVG(total) as avg_order'),
                DB::raw('SUM(tax) as tax_total')
            )
            ->groupBy('date')
            ->orderByDesc('date')
            ->get();

        // Payment method breakdown (from payments table)
        $paymentMethods = \App\Models\Payment::where('restaurant_id', $restaurantId)
            ->where('status', 'paid')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select('method', DB::raw('COUNT(*) as count'), DB::raw('SUM(amount) as total'))
            ->groupBy('method')
            ->orderByDesc('total')
            ->get();

        // Order status breakdown (instead of order_type)
        $orderStatuses = Order::where('restaurant_id', $restaurantId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select('status', DB::raw('COUNT(*) as count'), DB::raw('SUM(total) as total'))
            ->groupBy('status')
            ->orderByDesc('total')
            ->get();

        // Best vs worst day
        $bestDay = $dailyBreakdown->sortByDesc('revenue')->first();
        $worstDay = $dailyBreakdown->where('revenue', '>', 0)->sortBy('revenue')->first();

        return view('livewire.owner.analytics.revenue-reports', [
            'totalRevenue' => $totalRevenue,
            'totalExpenses' => $totalExpenses,
            'netProfit' => $netProfit,
            'totalOrders' => $totalOrders,
            'avgOrderValue' => $avgOrderValue,
            'totalTax' => $totalTax,
            'dailyBreakdown' => $dailyBreakdown,
            'paymentMethods' => $paymentMethods,
            'orderStatuses' => $orderStatuses,
            'bestDay' => $bestDay,
            'worstDay' => $worstDay,
        ]);
    }
}
