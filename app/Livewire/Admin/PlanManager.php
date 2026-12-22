<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Plan;
use App\Models\Feature;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

#[Layout('layouts.admin')]
class PlanManager extends Component
{
    public bool $showEditModal = false;
    public bool $isEditing = false;
    
    // Form fields
    public ?int $planId = null;
    public string $name = '';
    public string $slug = '';
    public float $price = 0.00;
    public string $interval = 'monthly';
    public string $description = '';
    public bool $isActive = true;
    public array $selectedFeatures = [];

    public function openAddModal()
    {
        $this->resetForm();
        $this->isEditing = false;
        $this->showEditModal = true;
    }

    public function openEditModal(int $id)
    {
        $this->resetForm();
        $plan = Plan::with('features')->findOrFail($id);
        $this->planId = $plan->id;
        $this->name = $plan->name;
        $this->slug = $plan->slug;
        $this->price = (float) $plan->price;
        $this->interval = $plan->interval;
        $this->description = $plan->description ?? '';
        $this->isActive = (bool) $plan->is_active;
        $this->selectedFeatures = $plan->features->pluck('id')->map(fn($id) => (string)$id)->toArray();

        $this->isEditing = true;
        $this->showEditModal = true;
    }

    public function closeEditModal()
    {
        $this->showEditModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->planId = null;
        $this->name = '';
        $this->slug = '';
        $this->price = 0.00;
        $this->interval = 'monthly';
        $this->description = '';
        $this->isActive = true;
        $this->selectedFeatures = [];
        $this->resetValidation();
    }

    public function updatedName()
    {
        if (!$this->isEditing) {
            $this->slug = Str::slug($this->name);
        }
    }

    public function savePlan()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'slug' => [
                'required',
                'string',
                'max:255',
                $this->isEditing ? Rule::unique('plans')->ignore($this->planId) : 'unique:plans',
            ],
            'price' => 'required|numeric|min:0',
            'interval' => 'required|string|in:monthly,yearly',
            'description' => 'nullable|string|max:500',
            'isActive' => 'boolean',
            'selectedFeatures' => 'array',
        ]);

        if ($this->isEditing) {
            $plan = Plan::findOrFail($this->planId);
            $plan->update([
                'name' => $this->name,
                'slug' => $this->slug,
                'price' => $this->price,
                'interval' => $this->interval,
                'description' => $this->description,
                'is_active' => $this->isActive,
            ]);
            $plan->features()->sync($this->selectedFeatures);
            session()->flash('message', "Subscription Plan '{$plan->name}' updated successfully.");
        } else {
            $plan = Plan::create([
                'name' => $this->name,
                'slug' => $this->slug,
                'price' => $this->price,
                'interval' => $this->interval,
                'description' => $this->description,
                'is_active' => $this->isActive,
            ]);
            $plan->features()->sync($this->selectedFeatures);
            session()->flash('message', "Subscription Plan '{$plan->name}' created successfully.");
        }

        $this->closeEditModal();
    }

    public function toggleActive(int $id)
    {
        $plan = Plan::findOrFail($id);
        $plan->update([
            'is_active' => !$plan->is_active
        ]);
        session()->flash('message', "Plan '{$plan->name}' status updated.");
    }

    public function deletePlan(int $id)
    {
        $plan = Plan::findOrFail($id);
        
        if ($plan->subscriptions()->where('status', 'active')->exists()) {
            session()->flash('error', "Cannot delete plan '{$plan->name}' because it has active subscriptions.");
            return;
        }

        $plan->features()->detach();
        $plan->delete();
        session()->flash('message', "Plan deleted successfully.");
    }

    public function render()
    {
        $plans = Plan::with('features')->get();
        $features = Feature::all();

        return view('livewire.admin.plan-manager', [
            'plans' => $plans,
            'features' => $features,
        ]);
    }
}
