<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Feature;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

#[Layout('layouts.admin')]
class FeatureManager extends Component
{
    public string $search = '';
    
    // Feature Form State
    public ?int $featureId = null;
    public string $name = '';
    public string $slug = '';
    public string $group = 'management';
    public string $description = '';

    // Modals
    public bool $showEditModal = false;
    public bool $isEditing = false;

    public function openAddModal()
    {
        $this->resetForm();
        $this->isEditing = false;
        $this->showEditModal = true;
    }

    public function openEditModal(int $id)
    {
        $this->resetForm();
        $feature = Feature::findOrFail($id);
        $this->featureId = $feature->id;
        $this->name = $feature->name;
        $this->slug = $feature->slug;
        $this->group = $feature->group ?? 'management';
        $this->description = $feature->description ?? '';
        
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
        $this->featureId = null;
        $this->name = '';
        $this->slug = '';
        $this->group = 'management';
        $this->description = '';
        $this->resetValidation();
    }

    public function updatedName()
    {
        if (!$this->isEditing) {
            $this->slug = Str::slug($this->name);
        }
    }

    public function saveFeature()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'slug' => [
                'required',
                'string',
                'max:255',
                $this->isEditing ? Rule::unique('features')->ignore($this->featureId) : 'unique:features',
            ],
            'group' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
        ]);

        if ($this->isEditing) {
            $feature = Feature::findOrFail($this->featureId);
            $feature->update([
                'name' => $this->name,
                'slug' => $this->slug,
                'group' => $this->group,
                'description' => $this->description,
            ]);
            session()->flash('message', "Feature '{$feature->name}' updated successfully.");
        } else {
            $feature = Feature::create([
                'name' => $this->name,
                'slug' => $this->slug,
                'group' => $this->group,
                'description' => $this->description,
            ]);
            session()->flash('message', "Feature '{$feature->name}' created successfully.");
        }

        $this->closeEditModal();
    }

    public function deleteFeature(int $id)
    {
        $feature = Feature::findOrFail($id);
        $feature->plans()->detach();
        $feature->delete();
        session()->flash('message', "Feature deleted successfully.");
    }

    public function render()
    {
        $query = Feature::query();

        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('slug', 'like', '%' . $this->search . '%')
                  ->orWhere('group', 'like', '%' . $this->search . '%');
            });
        }

        $features = $query->latest()->get();

        return view('livewire.admin.feature-manager', [
            'features' => $features,
        ]);
    }
}
