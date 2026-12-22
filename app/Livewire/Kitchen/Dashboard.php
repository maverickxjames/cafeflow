<?php

namespace App\Livewire\Kitchen;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Restaurant;
use App\Services\OrderService;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.kitchen')]
#[Title('Kitchen Display')]
class Dashboard extends Component
{
    public Restaurant $restaurant;
    public string $viewMode = 'kot'; // 'kot' or 'aggregate'

    public function mount(string $restaurant_slug)
    {
        $this->restaurant = Restaurant::where('slug', $restaurant_slug)->firstOrFail();
        app()->instance('current_restaurant', $this->restaurant);
    }

    public function getListeners(): array
    {
        return [
            "echo:restaurant.{$this->restaurant->id}.kitchen,order.placed" => 'newOrderReceived',
            "echo:restaurant.{$this->restaurant->id}.kitchen,order.status.updated" => 'orderUpdated',
        ];
    }

    public function newOrderReceived(): void
    {
        $this->dispatch('play-notification-sound');
    }

    public function orderUpdated(): void
    {
        // Triggers re-render
    }

    public function toggleViewMode(): void
    {
        $this->viewMode = $this->viewMode === 'kot' ? 'aggregate' : 'kot';
    }

    public function acceptOrder(int $orderId): void
    {
        $order = Order::findOrFail($orderId);
        app(OrderService::class)->updateStatus($order, 'accepted');

        // Start all items preparing
        $order->items()->where('status', 'pending')->each(function ($item) {
            $item->markPreparing();
        });
    }

    public function startPreparing(int $orderId): void
    {
        $order = Order::findOrFail($orderId);
        app(OrderService::class)->updateStatus($order, 'preparing');

        // Start all items preparing
        $order->items()->where('status', 'pending')->each(function ($item) {
            $item->markPreparing();
        });
    }

    public function markReady(int $orderId): void
    {
        $order = Order::findOrFail($orderId);
        app(OrderService::class)->updateStatus($order, 'ready');
    }

    public function markItemPreparing(int $itemId): void
    {
        $item = OrderItem::findOrFail($itemId);
        $item->markPreparing();
    }

    public function markItemReady(int $itemId): void
    {
        $item = OrderItem::findOrFail($itemId);
        $item->markReady();

        // Check if all items in the order are ready → auto-transition order
        $order = $item->order->fresh(['items']);
        if ($order->allItemsReady() && $order->status === 'preparing') {
            app(OrderService::class)->updateStatus($order, 'ready');
            $this->dispatch('play-ready-sound');
        }
    }

    public function markAllItemsReady(int $orderId): void
    {
        $order = Order::with('items')->findOrFail($orderId);
        $order->items()->where('status', '!=', 'ready')->each(function ($item) {
            $item->markReady();
        });

        if ($order->status === 'preparing') {
            app(OrderService::class)->updateStatus($order->fresh(), 'ready');
            $this->dispatch('play-ready-sound');
        }
    }

    public function togglePriority(int $orderId): void
    {
        $order = Order::findOrFail($orderId);
        $order->update(['is_priority' => !$order->is_priority]);
    }

    public function render()
    {
        $baseQuery = $this->restaurant->orders()
            ->with(['items.menuItem', 'items.variant', 'table', 'customer']);

        $pendingOrders = (clone $baseQuery)
            ->where('status', 'pending')
            ->orderByDesc('is_priority')
            ->orderBy('created_at')
            ->get();

        $acceptedOrders = (clone $baseQuery)
            ->where('status', 'accepted')
            ->orderByDesc('is_priority')
            ->orderBy('created_at')
            ->get();

        $preparingOrders = (clone $baseQuery)
            ->where('status', 'preparing')
            ->orderByDesc('is_priority')
            ->orderBy('created_at')
            ->get();

        $readyOrders = (clone $baseQuery)
            ->where('status', 'ready')
            ->orderBy('ready_at', 'desc')
            ->limit(10)
            ->get();

        // Aggregate view data: group all active items by item_name
        $aggregateItems = collect();
        if ($this->viewMode === 'aggregate') {
            $aggregateItems = OrderItem::whereHas('order', function ($q) {
                    $q->where('restaurant_id', $this->restaurant->id)
                      ->whereIn('status', ['accepted', 'preparing']);
                })
                ->with(['order.table'])
                ->whereIn('status', ['pending', 'preparing'])
                ->get()
                ->groupBy('item_name')
                ->map(function ($items, $name) {
                    return [
                        'name' => $name,
                        'total_qty' => $items->sum('quantity'),
                        'pending_qty' => $items->where('status', 'pending')->sum('quantity'),
                        'preparing_qty' => $items->where('status', 'preparing')->sum('quantity'),
                        'items' => $items,
                        'tables' => $items->map(fn ($i) => $i->order->table?->table_number)->unique()->filter()->values()->toArray(),
                        'station' => $items->first()->station ?? 'General',
                    ];
                })
                ->sortByDesc('total_qty')
                ->values();
        }

        return view('livewire.kitchen.dashboard', [
            'pendingOrders' => $pendingOrders,
            'acceptedOrders' => $acceptedOrders,
            'preparingOrders' => $preparingOrders,
            'readyOrders' => $readyOrders,
            'aggregateItems' => $aggregateItems,
        ]);
    }
}
