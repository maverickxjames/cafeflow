<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Models\Order;

#[Layout('layouts.owner')]
#[Title('Live Orders')]
class OrderManager extends Component
{
    public function updateStatus($orderId, $status)
    {
        $restaurant = auth()->user()->currentRestaurant();
        $order = Order::where('restaurant_id', $restaurant->id)->findOrFail($orderId);
        
        try {
            app(\App\Services\OrderService::class)->updateStatus($order, $status);
            $this->dispatch('notify', message: 'Order status updated successfully!');
        } catch (\Exception $e) {
            $this->dispatch('notify', message: $e->getMessage(), type: 'error');
        }
    }

    #[On('order-updated')]
    public function render()
    {
        $restaurant = auth()->user()->currentRestaurant();

        $activeOrders = $restaurant->orders()
            ->whereIn('status', ['pending', 'accepted', 'preparing', 'ready', 'served'])
            ->with(['table', 'customer'])
            ->latest()
            ->get();

        return view('livewire.owner.order-manager', [
            'activeOrders' => $activeOrders,
        ]);
    }
}
