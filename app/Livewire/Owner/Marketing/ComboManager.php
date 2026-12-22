<?php

namespace App\Livewire\Owner\Marketing;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use App\Models\Combo;
use App\Models\MenuItem;
use Illuminate\Support\Facades\Storage;

#[Layout('layouts.owner')]
class ComboManager extends Component
{
    use WithFileUploads;

    public $combos;
    public $showModal = false;
    public $editingCombo = null;

    // Form fields
    public $name, $description, $price, $image, $is_active = true, $selectedItems = [];

    protected $rules = [
        'name' => 'required|min:3',
        'price' => 'required|numeric|min:0',
        'selectedItems' => 'required|array|min:2',
        'image' => 'nullable|image|max:1024',
    ];

    public function mount()
    {
        if (auth()->check()) {
            $this->loadCombos();
        }
    }

    public function loadCombos()
    {
        $this->combos = auth()->user()->currentRestaurant()->combos()->with('menuItems')->get();
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function editCombo(Combo $combo)
    {
        $this->editingCombo = $combo;
        $this->name = $combo->name;
        $this->description = $combo->description;
        $this->price = $combo->price;
        $this->is_active = $combo->is_active;
        $this->selectedItems = $combo->menuItems->pluck('id')->toArray();
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset(['name', 'description', 'price', 'image', 'is_active', 'selectedItems', 'editingCombo']);
    }

    public function save()
    {
        $this->validate();

        $data = [
            'restaurant_id' => auth()->user()->currentRestaurant()->id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'is_active' => $this->is_active,
        ];

        if ($this->image) {
            $data['image_path'] = $this->image->store('combos', 'public');
        }

        if ($this->editingCombo) {
            $this->editingCombo->update($data);
            $this->editingCombo->menuItems()->sync($this->selectedItems);
            $msg = 'Combo updated!';
        } else {
            $combo = Combo::create($data);
            $combo->menuItems()->attach($this->selectedItems);
            $msg = 'Combo created!';
        }

        $this->showModal = false;
        $this->resetForm();
        $this->loadCombos();
    }

    public function toggleStatus(Combo $combo)
    {
        $combo->update(['is_active' => !$combo->is_active]);
        $this->loadCombos();
    }

    public function deleteCombo(Combo $combo)
    {
        if ($combo->image_path) {
            Storage::disk('public')->delete($combo->image_path);
        }
        $combo->delete();
        $this->loadCombos();
    }

    public function render()
    {
        return view('livewire.owner.marketing.combo-manager', [
            'allMenuItems' => auth()->user()->currentRestaurant()->menuItems()->get()
        ]);
    }
}
