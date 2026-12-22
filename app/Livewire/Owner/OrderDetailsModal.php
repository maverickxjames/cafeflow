<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Order;

class OrderDetailsModal extends Component
{
    public ?int $selectedOrderId = null;
    public ?Order $selectedOrder = null;
    public bool $showOrderDetails = false;
    public string $paymentMethod = 'cash';
    public float $amountPaid = 0.0;

    #[On('open-order-details')]
    public function openOrderDetails($orderId)
    {
        $restaurant = auth()->user()->currentRestaurant();
        $this->selectedOrder = Order::where('restaurant_id', $restaurant->id)
            ->with(['items.menuItem', 'items.variant', 'table', 'customer', 'payment'])
            ->findOrFail($orderId);
            
        $this->selectedOrderId = $orderId;
        $this->amountPaid = (float) $this->selectedOrder->total;
        $this->paymentMethod = 'cash';
        $this->showOrderDetails = true;
    }

    public function closeOrderDetails()
    {
        $this->showOrderDetails = false;
        $this->selectedOrder = null;
        $this->selectedOrderId = null;
    }

    public function advanceOrderStatus()
    {
        if (!$this->selectedOrder) return;
        
        $transitions = [
            'pending' => 'accepted',
            'accepted' => 'preparing',
            'preparing' => 'ready',
            'ready' => 'served',
            'served' => 'completed',
        ];
        
        $currentStatus = $this->selectedOrder->status;
        if (isset($transitions[$currentStatus])) {
            app(\App\Services\OrderService::class)->updateStatus($this->selectedOrder, $transitions[$currentStatus]);
            $this->selectedOrder->refresh();
            $this->selectedOrder->load(['items.menuItem', 'items.variant', 'table', 'customer', 'payment']);
            $this->dispatch('notify', message: 'Order status updated!');
            $this->dispatch('order-updated'); // Tell parent to refresh list if needed
        }
    }

    public function cancelOrder()
    {
        if (!$this->selectedOrder) return;
        app(\App\Services\OrderService::class)->updateStatus($this->selectedOrder, 'cancelled');
        $this->selectedOrder->refresh();
        $this->dispatch('notify', message: 'Order cancelled!');
        $this->dispatch('order-updated');
    }

    public function setPaymentMethod($method)
    {
        $this->paymentMethod = $method;
    }

    public function processPayment()
    {
        if (!$this->selectedOrder) return;

        $dbPaymentMethod = match ($this->paymentMethod) {
            'cash' => 'counter',
            'card' => 'card',
            'upi' => 'upi',
            default => 'counter',
        };

        \App\Models\Payment::updateOrCreate(
            ['order_id' => $this->selectedOrder->id],
            [
                'restaurant_id' => $this->selectedOrder->restaurant_id,
                'customer_id' => $this->selectedOrder->customer_id,
                'amount' => $this->amountPaid,
                'method' => $dbPaymentMethod,
                'status' => 'paid',
                'paid_at' => now(),
            ]
        );

        $this->dispatch('notify', message: 'Payment recorded successfully!');
        $this->selectedOrder->refresh();
        $this->selectedOrder->load(['payment']);
        $this->dispatch('order-updated');
    }

    public function deleteItem($itemId)
    {
        if (!$this->selectedOrder) return;

        if (in_array($this->selectedOrder->status, ['completed', 'cancelled'])) {
            $this->dispatch('notify', message: 'Cannot modify a completed or cancelled order.', type: 'error');
            return;
        }

        $item = \App\Models\OrderItem::where('order_id', $this->selectedOrder->id)->findOrFail($itemId);
        $itemTotal = $item->total_price;
        $item->delete();

        // Basic recalculation
        $this->selectedOrder->subtotal -= $itemTotal;
        $this->selectedOrder->total -= $itemTotal;
        $this->selectedOrder->save();
        
        $this->dispatch('notify', message: 'Item removed from order.');
        $this->selectedOrder->refresh();
        $this->selectedOrder->load(['items.menuItem', 'items.variant', 'table', 'customer', 'payment']);
        $this->amountPaid = (float) $this->selectedOrder->total; 
        $this->dispatch('order-updated');
    }

    public function render()
    {
        return view('livewire.owner.order-details-modal');
    }
}
