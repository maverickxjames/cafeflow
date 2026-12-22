<?php

namespace App\Livewire\Waiter;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Models\Order;

#[Layout('layouts.owner')]
#[Title('Waiter Dashboard')]
class WaiterDashboard extends Component
{
    public string $statusFilter = 'active';

    public function render()
    {
        $restaurant = auth()->user()->currentRestaurant();
        $user = auth()->user();

        $query = $restaurant->orders()
            ->with(['items.menuItem', 'table', 'customer', 'waiter'])
            ->whereDate('created_at', today());

        // Stats
        $todayAll = $restaurant->orders()->whereDate('created_at', today());
        $myOrders = (clone $todayAll)->where('waiter_id', $user->id)->count();
        $activeOrders = (clone $todayAll)->whereIn('status', ['pending', 'accepted', 'preparing', 'ready'])->count();
        $completedOrders = (clone $todayAll)->where('waiter_id', $user->id)->whereIn('status', ['served', 'completed'])->count();
        $totalRevenue = (clone $todayAll)->where('waiter_id', $user->id)->whereIn('status', ['served', 'completed'])->sum('total');

        // Filter
        if ($this->statusFilter === 'active') {
            $query->whereIn('status', ['pending', 'accepted', 'preparing', 'ready']);
        } elseif ($this->statusFilter === 'my') {
            $query->where('waiter_id', $user->id);
        } elseif ($this->statusFilter === 'unassigned') {
            $query->whereNull('waiter_id')->whereIn('status', ['pending', 'accepted', 'preparing', 'ready']);
        }

        $orders = $query->latest()->get();

        return view('livewire.waiter.waiter-dashboard', [
            'orders' => $orders,
            'myOrders' => $myOrders,
            'activeOrders' => $activeOrders,
            'completedOrders' => $completedOrders,
            'totalRevenue' => $totalRevenue,
        ]);
    }

    public function claimOrder($orderId)
    {
        $restaurant = auth()->user()->currentRestaurant();
        $order = $restaurant->orders()->findOrFail($orderId);
        
        $order->update(['waiter_id' => auth()->id()]);
        $this->dispatch('notify', message: 'Order assigned to you!');
    }

    public function advanceStatus($orderId)
    {
        $restaurant = auth()->user()->currentRestaurant();
        $order = $restaurant->orders()->findOrFail($orderId);

        $transitions = [
            'pending' => 'accepted',
            'accepted' => 'preparing',
            'preparing' => 'ready',
            'ready' => 'served',
        ];

        if (isset($transitions[$order->status])) {
            app(\App\Services\OrderService::class)->updateStatus($order, $transitions[$order->status]);
            $this->dispatch('notify', message: 'Order status updated!');
        }
    }
}
