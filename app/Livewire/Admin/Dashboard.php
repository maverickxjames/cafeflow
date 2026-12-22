<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Restaurant;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Support\Facades\DB;

#[Layout('layouts.admin')]
class Dashboard extends Component
{
    public function render()
    {
        $totalRestaurants = Restaurant::count();
        $pendingApprovals = Restaurant::where('status', 'pending')->count();
        $totalUsers = User::count();
        
        // Sum active subscriptions plan prices
        $totalRevenue = Subscription::where('status', 'active')
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>', now());
            })
            ->join('plans', 'subscriptions.plan_id', '=', 'plans.id')
            ->sum('plans.price');
        
        // Get recent signups
        $recentRestaurants = Restaurant::with('subscriptions.plan')->latest()->take(5)->get();

        // Get daily subscription revenue stats for the last 7 days for small Spark charts
        $dailyRevenue = Subscription::where('status', 'active')
            ->where('subscriptions.created_at', '>=', now()->subDays(7))
            ->join('plans', 'subscriptions.plan_id', '=', 'plans.id')
            ->select(DB::raw('DATE(subscriptions.created_at) as date'), DB::raw('SUM(plans.price) as total'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('livewire.admin.dashboard', [
            'totalRestaurants' => $totalRestaurants,
            'pendingApprovals' => $pendingApprovals,
            'totalUsers' => $totalUsers,
            'totalRevenue' => $totalRevenue,
            'recentRestaurants' => $recentRestaurants,
            'dailyRevenue' => $dailyRevenue,
        ]);
    }
}
