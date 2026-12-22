<?php

namespace App\Livewire\Owner\Analytics;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

#[Layout('layouts.owner')]
class StaffEfficiency extends Component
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

        $completedOrders = Order::where('restaurant_id', $restaurantId)
            ->where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('completed_at')
            ->get();

        // Average times (in minutes)
        $avgAcceptTime = 0;
        $avgPrepTime = 0;
        $avgTotalTime = 0;
        $acceptCount = 0;
        $prepCount = 0;
        $totalCount = 0;

        foreach ($completedOrders as $order) {
            if ($order->accepted_at) {
                $avgAcceptTime += Carbon::parse($order->created_at)->diffInMinutes(Carbon::parse($order->accepted_at));
                $acceptCount++;
            }
            if ($order->accepted_at && $order->ready_at) {
                $avgPrepTime += Carbon::parse($order->accepted_at)->diffInMinutes(Carbon::parse($order->ready_at));
                $prepCount++;
            }
            if ($order->completed_at) {
                $avgTotalTime += Carbon::parse($order->created_at)->diffInMinutes(Carbon::parse($order->completed_at));
                $totalCount++;
            }
        }

        $avgAcceptTime = $acceptCount > 0 ? round($avgAcceptTime / $acceptCount, 1) : 0;
        $avgPrepTime = $prepCount > 0 ? round($avgPrepTime / $prepCount, 1) : 0;
        $avgTotalTime = $totalCount > 0 ? round($avgTotalTime / $totalCount, 1) : 0;

        // Completion rate
        $allOrders = Order::where('restaurant_id', $restaurantId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();
        $cancelledOrders = Order::where('restaurant_id', $restaurantId)
            ->where('status', 'cancelled')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();
        $completionRate = $allOrders > 0 ? round((($allOrders - $cancelledOrders) / $allOrders) * 100, 1) : 0;

        // Daily efficiency trend
        $dailyEfficiency = Order::where('restaurant_id', $restaurantId)
            ->where('status', 'completed')
            ->whereNotNull('completed_at')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as orders'),
                DB::raw('AVG(TIMESTAMPDIFF(MINUTE, created_at, completed_at)) as avg_time')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Speed breakdown
        $fast = $completedOrders->filter(fn($o) => $o->completed_at && Carbon::parse($o->created_at)->diffInMinutes(Carbon::parse($o->completed_at)) <= 15)->count();
        $medium = $completedOrders->filter(fn($o) => $o->completed_at && Carbon::parse($o->created_at)->diffInMinutes(Carbon::parse($o->completed_at)) > 15 && Carbon::parse($o->created_at)->diffInMinutes(Carbon::parse($o->completed_at)) <= 30)->count();
        $slow = $completedOrders->filter(fn($o) => $o->completed_at && Carbon::parse($o->created_at)->diffInMinutes(Carbon::parse($o->completed_at)) > 30)->count();

        // Priority orders
        $priorityOrders = Order::where('restaurant_id', $restaurantId)
            ->where('is_priority', true)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        return view('livewire.owner.analytics.staff-efficiency', [
            'avgAcceptTime' => $avgAcceptTime,
            'avgPrepTime' => $avgPrepTime,
            'avgTotalTime' => $avgTotalTime,
            'completionRate' => $completionRate,
            'completedCount' => $completedOrders->count(),
            'cancelledOrders' => $cancelledOrders,
            'dailyEfficiency' => $dailyEfficiency,
            'fast' => $fast,
            'medium' => $medium,
            'slow' => $slow,
            'priorityOrders' => $priorityOrders,
        ]);
    }
}
