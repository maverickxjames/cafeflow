<?php

namespace App\Livewire\Owner\Analytics;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

#[Layout('layouts.owner')]
class PeakHourAnalytics extends Component
{
    public $period = '30';

    public function render()
    {
        $restaurant = auth()->user()->currentRestaurant();
        $restaurantId = $restaurant->id;

        $days = $this->period === 'today' ? 1 : ($this->period === 'yesterday' ? 1 : (int)$this->period);
        $endDate = Carbon::now()->endOfDay();
        $startDate = $this->period === 'yesterday'
            ? Carbon::now()->subDay()->startOfDay()
            : Carbon::now()->subDays(max($days - 1, 0))->startOfDay();
        if ($this->period === 'yesterday') {
            $endDate = Carbon::now()->subDay()->endOfDay();
        }

        // Heatmap: orders grouped by day-of-week and hour
        $heatmapRaw = Order::where('restaurant_id', $restaurantId)
            ->where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(
                DB::raw('DAYOFWEEK(created_at) as dow'),
                DB::raw('HOUR(created_at) as hour'),
                DB::raw('COUNT(*) as order_count'),
                DB::raw('SUM(total) as revenue')
            )
            ->groupBy('dow', 'hour')
            ->get();

        // Build heatmap grid (7 days x 24 hours)
        $dayNames = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        $heatmap = [];
        $maxOrders = 1;

        foreach ($dayNames as $i => $day) {
            $heatmap[$day] = array_fill(0, 24, 0);
        }

        foreach ($heatmapRaw as $row) {
            // MySQL DAYOFWEEK: 1=Sun, 2=Mon, ..., 7=Sat
            $dayIndex = ($row->dow + 5) % 7; // Convert to 0=Mon, 6=Sun
            $heatmap[$dayNames[$dayIndex]][$row->hour] = $row->order_count;
            $maxOrders = max($maxOrders, $row->order_count);
        }

        // Busiest hour overall
        $busiestHour = Order::where('restaurant_id', $restaurantId)
            ->where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(DB::raw('HOUR(created_at) as hour'), DB::raw('COUNT(*) as cnt'))
            ->groupBy('hour')
            ->orderByDesc('cnt')
            ->first();

        // Busiest day
        $busiestDay = Order::where('restaurant_id', $restaurantId)
            ->where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(DB::raw('DAYNAME(created_at) as day_name'), DB::raw('COUNT(*) as cnt'))
            ->groupBy('day_name')
            ->orderByDesc('cnt')
            ->first();

        // Hourly distribution for bar chart
        $hourlyData = Order::where('restaurant_id', $restaurantId)
            ->where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(DB::raw('HOUR(created_at) as hour'), DB::raw('COUNT(*) as cnt'))
            ->groupBy('hour')
            ->orderBy('hour')
            ->pluck('cnt', 'hour')
            ->toArray();

        $hourlyChart = [];
        for ($h = 0; $h < 24; $h++) {
            $hourlyChart['labels'][] = str_pad($h, 2, '0', STR_PAD_LEFT) . ':00';
            $hourlyChart['data'][] = $hourlyData[$h] ?? 0;
        }

        // Total orders in period
        $totalOrders = Order::where('restaurant_id', $restaurantId)
            ->where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        // Avg orders per day
        $avgPerDay = $days > 0 ? round($totalOrders / $days, 1) : 0;

        return view('livewire.owner.analytics.peak-hour-analytics', [
            'heatmap' => $heatmap,
            'maxOrders' => $maxOrders,
            'dayNames' => $dayNames,
            'busiestHour' => $busiestHour,
            'busiestDay' => $busiestDay,
            'hourlyChart' => $hourlyChart,
            'totalOrders' => $totalOrders,
            'avgPerDay' => $avgPerDay,
        ]);
    }
}
