<?php

namespace App\Livewire\Owner\Analytics;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

#[Layout('layouts.owner')]
class SalesAnalytics extends Component
{
    public $period = '30';

    protected $queryString = ['period'];

    public function render()
    {
        $restaurant = auth()->user()->currentRestaurant();
        
        $endDate = Carbon::now()->endOfDay();
        
        if ($this->period === 'today') {
            $startDate = Carbon::now()->startOfDay();
            $periodDays = 1;
        } elseif ($this->period === 'yesterday') {
            $startDate = Carbon::now()->subDay()->startOfDay();
            $endDate = Carbon::now()->subDay()->endOfDay();
            $periodDays = 1;
        } else {
            $periodDays = (int)$this->period;
            $startDate = Carbon::now()->subDays($periodDays - 1)->startOfDay();
        }

        // Base Query
        $ordersQuery = Order::where('restaurant_id', $restaurant->id)
            ->where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate]);

        // Metrics
        $totalRevenue = (clone $ordersQuery)->sum('total');
        $totalOrders = (clone $ordersQuery)->count();
        $averageOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

        // Daily Revenue Data for Chart
        // Group by Date
        $dailyRevenue = (clone $ordersQuery)
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total) as revenue'))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('revenue', 'date')
            ->toArray();

        $chartData = [
            'labels' => [],
            'data' => []
        ];
        
        if ($periodDays === 1) {
            // Hourly for Today/Yesterday
            $hourlyRevenue = (clone $ordersQuery)
                ->select(DB::raw('HOUR(created_at) as hour'), DB::raw('SUM(total) as revenue'))
                ->groupBy('hour')
                ->orderBy('hour')
                ->get()
                ->pluck('revenue', 'hour')
                ->toArray();

            for ($i = 0; $i < 24; $i++) {
                $chartData['labels'][] = str_pad($i, 2, '0', STR_PAD_LEFT) . ':00';
                $chartData['data'][] = $hourlyRevenue[$i] ?? 0;
            }
        } else {
            for ($i = 0; $i < $periodDays; $i++) {
                $date = (clone $startDate)->addDays($i)->format('Y-m-d');
                $chartData['labels'][] = Carbon::parse($date)->format('M d');
                $chartData['data'][] = $dailyRevenue[$date] ?? 0;
            }
        }

        $this->dispatch('chart-updated', data: $chartData);

        return view('livewire.owner.analytics.sales-analytics', [
            'totalRevenue' => $totalRevenue,
            'totalOrders' => $totalOrders,
            'averageOrderValue' => $averageOrderValue,
            'chartData' => $chartData,
        ]);
    }
}
