<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.owner')]
#[Title('Dashboard')]
class Dashboard extends Component
{
    public function render()
    {
        $restaurant = auth()->user()->currentRestaurant();
        
        $todayOrders = $restaurant->orders()->whereDate('created_at', today())->get();
        
        $revenue = $todayOrders->whereNotIn('status', ['cancelled'])->sum('total');
        $activeOrdersCount = $todayOrders->whereNotIn('status', ['completed', 'cancelled'])->count();
        $totalOrdersCount = $todayOrders->count();
        
        $availableTablesCount = $restaurant->tables()->where('status', 'available')->count();
        $totalTablesCount = $restaurant->tables()->count();

        $recentOrders = $restaurant->orders()
            ->with(['table', 'customer'])
            ->latest()
            ->take(5)
            ->get();

        return view('livewire.owner.dashboard', [
            'revenue' => $revenue,
            'activeOrdersCount' => $activeOrdersCount,
            'totalOrdersCount' => $totalOrdersCount,
            'availableTablesCount' => $availableTablesCount,
            'totalTablesCount' => $totalTablesCount,
            'recentOrders' => $recentOrders,
        ]);
    }
}
