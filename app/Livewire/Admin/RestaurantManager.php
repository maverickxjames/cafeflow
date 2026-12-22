<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Restaurant;
use App\Models\Plan;
use App\Models\Subscription;

#[Layout('layouts.admin')]
class RestaurantManager extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = 'all';
    
    // Modals
    public ?Restaurant $selectedRestaurant = null;
    public bool $showReviewModal = false;
    public bool $showPlanModal = false;
    
    // Form Inputs
    public string $onboardingNotes = '';
    public ?int $selectedPlanId = null;

    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => 'all'],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function openReview(int $restaurantId)
    {
        $this->selectedRestaurant = Restaurant::findOrFail($restaurantId);
        $this->onboardingNotes = $this->selectedRestaurant->onboarding_notes ?? '';
        $this->showReviewModal = true;
    }

    public function closeReview()
    {
        $this->showReviewModal = false;
        $this->selectedRestaurant = null;
    }

    public function approveRestaurant()
    {
        if (!$this->selectedRestaurant) return;
        
        $this->selectedRestaurant->update([
            'status' => 'approved',
            'onboarding_notes' => $this->onboardingNotes,
        ]);

        // Auto-assign Starter Plan if they do not have any active subscription
        if (!$this->selectedRestaurant->activeSubscription()) {
            $starterPlan = Plan::where('slug', 'starter')->first() ?? Plan::first();
            if ($starterPlan) {
                Subscription::create([
                    'restaurant_id' => $this->selectedRestaurant->id,
                    'plan_id' => $starterPlan->id,
                    'status' => 'active',
                    'starts_at' => now(),
                ]);
            }
        }

        session()->flash('message', "Restaurant '{$this->selectedRestaurant->name}' approved successfully!");
        $this->closeReview();
    }

    public function rejectRestaurant()
    {
        if (!$this->selectedRestaurant) return;

        $this->selectedRestaurant->update([
            'status' => 'rejected',
            'onboarding_notes' => $this->onboardingNotes,
        ]);

        session()->flash('message', "Restaurant '{$this->selectedRestaurant->name}' has been rejected.");
        $this->closeReview();
    }

    public function openPlanModal(int $restaurantId)
    {
        $this->selectedRestaurant = Restaurant::findOrFail($restaurantId);
        $activeSub = $this->selectedRestaurant->activeSubscription();
        $this->selectedPlanId = $activeSub ? $activeSub->plan_id : null;
        $this->showPlanModal = true;
    }

    public function closePlanModal()
    {
        $this->showPlanModal = false;
        $this->selectedRestaurant = null;
    }

    public function updatePlan()
    {
        if (!$this->selectedRestaurant || !$this->selectedPlanId) return;

        // Cancel previous active subscriptions
        Subscription::where('restaurant_id', $this->selectedRestaurant->id)
            ->where('status', 'active')
            ->update([
                'status' => 'expired',
                'ends_at' => now()
            ]);

        // Create new subscription
        Subscription::create([
            'restaurant_id' => $this->selectedRestaurant->id,
            'plan_id' => $this->selectedPlanId,
            'status' => 'active',
            'starts_at' => now(),
        ]);

        session()->flash('message', "Subscription plan updated successfully for '{$this->selectedRestaurant->name}'.");
        $this->closePlanModal();
    }

    public function toggleActive(int $restaurantId)
    {
        $restaurant = Restaurant::findOrFail($restaurantId);
        $restaurant->update([
            'is_active' => !$restaurant->is_active
        ]);

        session()->flash('message', "Status updated for '{$restaurant->name}'.");
    }

    public function render()
    {
        $query = Restaurant::with('subscriptions.plan', 'users');

        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%')
                  ->orWhere('phone', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->statusFilter !== 'all') {
            $query->where('status', $this->statusFilter);
        }

        $restaurants = $query->latest()->paginate(10);
        $plans = Plan::all();

        return view('livewire.admin.restaurant-manager', [
            'restaurants' => $restaurants,
            'plans' => $plans,
        ]);
    }
}
