<?php

namespace App\Livewire\Customer;

use App\Models\Order;
use App\Models\Restaurant;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.customer')]
#[Title('Order Tracking')]
class OrderTracking extends Component
{
    public Restaurant $restaurant;
    public Order $order;
    public string $previousStatus = '';

    public function mount(string $restaurant_slug, Order $order)
    {
        $this->restaurant = Restaurant::where('slug', $restaurant_slug)->firstOrFail();
        $this->order = $order->load(['items.menuItem', 'table']);
        $this->previousStatus = $this->order->status;
    }



    public function refreshOrder(): void
    {
        $this->checkStatus();
    }

    public function checkStatus(): void
    {
        $this->order->refresh();
    }

    public function getStatusStepsProperty(): array
    {
        $steps = [
            ['key' => 'pending', 'label' => 'Order Placed', 'icon' => '📋', 'time' => $this->order->created_at],
            ['key' => 'accepted', 'label' => 'Accepted', 'icon' => '✅', 'time' => $this->order->accepted_at],
            ['key' => 'preparing', 'label' => 'Preparing', 'icon' => '👨‍🍳', 'time' => $this->order->preparing_at],
            ['key' => 'ready', 'label' => 'Ready', 'icon' => '🔔', 'time' => $this->order->ready_at],
            ['key' => 'served', 'label' => 'Served', 'icon' => '🍽️', 'time' => $this->order->served_at],
        ];

        $statusOrder = ['pending', 'accepted', 'preparing', 'ready', 'served', 'completed'];
        $currentIndex = array_search($this->order->status, $statusOrder);

        return collect($steps)->map(function ($step, $index) use ($currentIndex) {
            $step['completed'] = $index <= $currentIndex;
            $step['current'] = $index === $currentIndex;
            return $step;
        })->toArray();
    }

    public function render()
    {
        return view('livewire.customer.order-tracking');
    }
}
