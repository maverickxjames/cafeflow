<?php

namespace App\Livewire\Owner;

use App\Models\Order;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.owner')]
#[Title('KOT Manager')]
class KotManager extends Component
{
    public string $search = '';
    public string $statusFilter = 'all';

    public function render()
    {
        $restaurant = auth()->user()->currentRestaurant();

        $query = $restaurant->orders()
            ->with(['items.menuItem', 'items.variant', 'table', 'customer'])
            ->whereNotNull('kot_number')
            ->whereDate('created_at', today());

        // Apply status filter
        if ($this->statusFilter !== 'all') {
            if ($this->statusFilter === 'active') {
                $query->whereIn('status', ['pending', 'accepted', 'preparing']);
            } elseif ($this->statusFilter === 'completed') {
                $query->whereIn('status', ['ready', 'served', 'completed']);
            } elseif ($this->statusFilter === 'cancelled') {
                $query->where('status', 'cancelled');
            }
        }

        // Apply search
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('kot_number', 'like', '%' . $this->search . '%')
                  ->orWhere('order_number', 'like', '%' . $this->search . '%');
            });
        }

        $kots = $query->latest()->get();

        // Stats
        $todayOrders = $restaurant->orders()
            ->whereNotNull('kot_number')
            ->whereDate('created_at', today());

        $totalKots = (clone $todayOrders)->count();
        $activeKots = (clone $todayOrders)->whereIn('status', ['pending', 'accepted', 'preparing'])->count();
        $completedKots = (clone $todayOrders)->whereIn('status', ['ready', 'served', 'completed'])->count();
        
        // Average prep time (from accepted_at to ready_at)
        $avgPrepTime = (clone $todayOrders)
            ->whereNotNull('accepted_at')
            ->whereNotNull('ready_at')
            ->get()
            ->avg(fn ($o) => $o->accepted_at->diffInMinutes($o->ready_at));

        return view('livewire.owner.kot-manager', [
            'kots' => $kots,
            'totalKots' => $totalKots,
            'activeKots' => $activeKots,
            'completedKots' => $completedKots,
            'avgPrepTime' => round($avgPrepTime ?? 0),
        ]);
    }
}
