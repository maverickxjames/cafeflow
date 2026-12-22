<?php

namespace App\Livewire\Owner\Analytics;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

#[Layout('layouts.owner')]
class AdvancedSalesAnalytics extends Component
{
    public $period = '30';
    public $loading = false;

    protected $queryString = ['period'];

    public function render()
    {
        $restaurant = auth()->user()->currentRestaurant();
        
        // Current Period
        $endDate = Carbon::now()->endOfDay();
        if ($this->period === 'today') {
            $startDate = Carbon::now()->startOfDay();
            $prevStartDate = Carbon::now()->subDay()->startOfDay();
            $prevEndDate = Carbon::now()->subDay()->endOfDay();
            $periodDays = 1;
        } elseif ($this->period === 'yesterday') {
            $startDate = Carbon::now()->subDay()->startOfDay();
            $endDate = Carbon::now()->subDay()->endOfDay();
            $prevStartDate = Carbon::now()->subDays(2)->startOfDay();
            $prevEndDate = Carbon::now()->subDays(2)->endOfDay();
            $periodDays = 1;
        } else {
            $periodDays = (int)$this->period;
            $startDate = Carbon::now()->subDays($periodDays - 1)->startOfDay();
            $prevStartDate = Carbon::now()->subDays($periodDays * 2 - 1)->startOfDay();
            $prevEndDate = (clone $startDate)->subSecond();
        }

        // --- Metrics & Comparison ---
        $currentData = $this->getMetrics($restaurant->id, $startDate, $endDate);
        $previousData = $this->getMetrics($restaurant->id, $prevStartDate, $prevEndDate);

        // --- Chart Data ---
        $chartData = $this->prepareChartData($restaurant->id, $startDate, $endDate, $periodDays);

        // --- Top Selling Items ---
        $topItems = OrderItem::whereHas('order', function($q) use ($restaurant, $startDate, $endDate) {
                $q->where('restaurant_id', $restaurant->id)
                  ->where('status', 'completed')
                  ->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->select('item_name', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(total_price) as total_revenue'))
            ->groupBy('item_name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        return view('livewire.owner.analytics.advanced-sales-analytics', [
            'metrics' => $currentData,
            'comparison' => $this->calculateComparison($currentData, $previousData),
            'chartData' => $chartData,
            'topItems' => $topItems,
        ]);
    }

    private function getMetrics($restaurantId, $start, $end)
    {
        $data = Order::where('restaurant_id', $restaurantId)
            ->where('status', 'completed')
            ->whereBetween('created_at', [$start, $end])
            ->select(
                DB::raw('SUM(total) as revenue'),
                DB::raw('COUNT(*) as total_orders'),
                DB::raw('AVG(total) as avg_value')
            )->first();

        return [
            'revenue' => (float)($data->revenue ?? 0),
            'orders' => (int)($data->total_orders ?? 0),
            'aov' => (float)($data->avg_value ?? 0),
        ];
    }

    private function calculateComparison($current, $previous)
    {
        return [
            'revenue_change' => $this->getPercentChange($current['revenue'], $previous['revenue']),
            'orders_change' => $this->getPercentChange($current['orders'], $previous['orders']),
            'aov_change' => $this->getPercentChange($current['aov'], $previous['aov']),
        ];
    }

    private function getPercentChange($current, $previous)
    {
        if ($previous == 0) return $current > 0 ? 100 : 0;
        return round((($current - $previous) / $previous) * 100, 1);
    }

    private function prepareChartData($restaurantId, $start, $end, $days)
    {
        $chart = ['labels' => [], 'data' => []];

        if ($days === 1) {
            $results = Order::where('restaurant_id', $restaurantId)
                ->where('status', 'completed')
                ->whereBetween('created_at', [$start, $end])
                ->select(DB::raw('HOUR(created_at) as hour'), DB::raw('SUM(total) as revenue'))
                ->groupBy('hour')->pluck('revenue', 'hour');

            for ($i = 0; $i < 24; $i++) {
                $chart['labels'][] = str_pad($i, 2, '0', STR_PAD_LEFT) . ':00';
                $chart['data'][] = (float)($results[$i] ?? 0);
            }
        } else {
            $results = Order::where('restaurant_id', $restaurantId)
                ->where('status', 'completed')
                ->whereBetween('created_at', [$start, $end])
                ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total) as revenue'))
                ->groupBy('date')->pluck('revenue', 'date');

            for ($i = 0; $i < $days; $i++) {
                $date = (clone $start)->addDays($i)->format('Y-m-d');
                $chart['labels'][] = Carbon::parse($date)->format('M d');
                $chart['data'][] = (float)($results[$date] ?? 0);
            }
        }

        return $chart;
    }
}
