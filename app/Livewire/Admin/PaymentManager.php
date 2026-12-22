<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Payment;
use App\Models\Restaurant;

#[Layout('layouts.admin')]
class PaymentManager extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = 'all';
    public string $methodFilter = 'all';
    public string $restaurantFilter = 'all';

    // Detail Modal
    public ?Payment $selectedPayment = null;
    public bool $showDetailModal = false;

    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => 'all'],
        'methodFilter' => ['except' => 'all'],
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

    public function updatingMethodFilter()
    {
        $this->resetPage();
    }

    public function updatingRestaurantFilter()
    {
        $this->resetPage();
    }

    public function openDetail(int $paymentId)
    {
        $this->selectedPayment = Payment::with('restaurant', 'order', 'customer')->findOrFail($paymentId);
        $this->showDetailModal = true;
    }

    public function closeDetail()
    {
        $this->showDetailModal = false;
        $this->selectedPayment = null;
    }

    public function render()
    {
        $query = Payment::with('restaurant', 'order', 'customer');

        if ($this->search) {
            $query->where(function($q) {
                $q->where('razorpay_payment_id', 'like', '%' . $this->search . '%')
                  ->orWhere('razorpay_order_id', 'like', '%' . $this->search . '%')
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

        if ($this->methodFilter !== 'all') {
            $query->where('method', $this->methodFilter);
        }

        if ($this->restaurantFilter !== 'all') {
            $query->where('restaurant_id', $this->restaurantFilter);
        }

        $payments = $query->latest()->paginate(10);
        $restaurants = Restaurant::select('id', 'name')->get();

        return view('livewire.admin.payment-manager', [
            'payments' => $payments,
            'restaurants' => $restaurants,
        ]);
    }
}
