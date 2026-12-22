<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Customer;
use App\Models\Restaurant;

#[Layout('layouts.admin')]
class CustomerManager extends Component
{
    use WithPagination;

    public string $search = '';
    public string $restaurantFilter = 'all';
    
    // Modal
    public ?Customer $selectedCustomer = null;
    public bool $showDetailModal = false;

    protected $queryString = [
        'search' => ['except' => ''],
        'restaurantFilter' => ['except' => 'all'],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingRestaurantFilter()
    {
        $this->resetPage();
    }

    public function openDetail(int $customerId)
    {
        $this->selectedCustomer = Customer::with('restaurant', 'orders.table')->findOrFail($customerId);
        $this->showDetailModal = true;
    }

    public function closeDetail()
    {
        $this->showDetailModal = false;
        $this->selectedCustomer = null;
    }

    public function render()
    {
        $query = Customer::with('restaurant');

        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%')
                  ->orWhere('phone', 'like', '%' . $this->search . '%')
                  ->orWhereHas('restaurant', function($sub) {
                      $sub->where('name', 'like', '%' . $this->search . '%');
                  });
            });
        }

        if ($this->restaurantFilter !== 'all') {
            $query->where('restaurant_id', $this->restaurantFilter);
        }

        $customers = $query->latest()->paginate(10);
        $restaurants = Restaurant::select('id', 'name')->get();

        return view('livewire.admin.customer-manager', [
            'customers' => $customers,
            'restaurants' => $restaurants,
        ]);
    }
}
