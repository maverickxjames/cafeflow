<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Order;
use App\Models\Restaurant;

#[Layout('layouts.admin')]
class OrderManager extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = 'all';
    public string $restaurantFilter = 'all';

    // Modal
    public ?Order $selectedOrder = null;
    public bool $showDetailModal = false;

    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => 'all'],
        'restaurantFilter' => ['except' => 'all'],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function updatingRestaurantFilter()
    {
        $this->resetPage();
    }

    public function openDetail(int $orderId)
    {
        $this->selectedOrder = Order::with('restaurant', 'table', 'customer', 'items.menuItem', 'items.variant', 'waiter')->findOrFail($orderId);
        $this->showDetailModal = true;
    }

    public function closeDetail()
    {
        $this->showDetailModal = false;
        $this->selectedOrder = null;
    }

    public function render()
    {
        $query = Order::with('restaurant', 'customer', 'table');

        if ($this->search) {
            $query->where(function($q) {
                $q->where('order_number', 'like', '%' . $this->search . '%')
                  ->orWhereHas('customer', function($sub) {
                      $sub->where('name', 'like', '%' . $this->search . '%');
                  })
                  ->orWhereHas('restaurant', function($sub) {
                      $sub->where('name', 'like', '%' . $this->search . '%');
                  });
            });
        }

        if ($this->statusFilter !== 'all') {
            $query->where('status', $this->statusFilter);
        }

        if ($this->restaurantFilter !== 'all') {
            $query->where('restaurant_id', $this->restaurantFilter);
        }

        $orders = $query->latest()->paginate(10);
        $restaurants = Restaurant::select('id', 'name')->get();

        return view('livewire.admin.order-manager', [
            'orders' => $orders,
            'restaurants' => $restaurants,
        ]);
    }
}
