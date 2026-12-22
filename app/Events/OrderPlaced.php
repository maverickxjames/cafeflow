<?php

namespace App\Events;

use App\Models\Order;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderPlaced implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Order $order)
    {
        $this->order->load(['items.menuItem', 'table', 'customer']);
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('restaurant.' . $this->order->restaurant_id . '.orders'),
            new Channel('restaurant.' . $this->order->restaurant_id . '.kitchen'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'order.placed';
    }

    public function broadcastWith(): array
    {
        return [
            'order' => [
                'id' => $this->order->id,
                'order_number' => $this->order->order_number,
                'table' => $this->order->table?->table_number,
                'status' => $this->order->status,
                'total' => $this->order->total,
                'items_count' => $this->order->items->count(),
                'items' => $this->order->items->map(fn($item) => [
                    'name' => $item->item_name,
                    'quantity' => $item->quantity,
                    'special_instructions' => $item->special_instructions,
                ])->toArray(),
                'created_at' => $this->order->created_at->toISOString(),
            ],
        ];
    }
}
