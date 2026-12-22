<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\InventoryItem;
use Carbon\Carbon;

#[Layout('layouts.owner')]
class InventoryManager extends Component
{
    public $showModal = false;
    public $editingItem = null;

    // Form fields
    public $name = '';
    public $current_stock = 0;
    public $unit = 'kg';
    public $reorder_level = 10;

    protected $rules = [
        'name' => 'required|min:2',
        'current_stock' => 'required|numeric|min:0',
        'unit' => 'required',
        'reorder_level' => 'required|numeric|min:0',
    ];

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function editItem(InventoryItem $item)
    {
        $this->editingItem = $item;
        $this->name = $item->name;
        $this->current_stock = $item->current_stock;
        $this->unit = $item->unit;
        $this->reorder_level = $item->reorder_level;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset(['name', 'current_stock', 'unit', 'reorder_level', 'editingItem']);
        $this->unit = 'kg';
    }

    public function save()
    {
        $this->validate();

        $data = [
            'restaurant_id' => auth()->user()->currentRestaurant()->id,
            'name' => $this->name,
            'current_stock' => $this->current_stock,
            'unit' => $this->unit,
            'reorder_level' => $this->reorder_level,
        ];

        if ($this->editingItem) {
            $this->editingItem->update($data);
        } else {
            InventoryItem::create($data);
        }

        $this->closeModal();
    }

    public function restock(InventoryItem $item, $amount)
    {
        $item->increment('current_stock', $amount);
        $item->update(['last_restocked_at' => now()]);
    }

    public function deleteItem(InventoryItem $item)
    {
        $item->delete();
    }

    public function render()
    {
        $items = auth()->user()->currentRestaurant()
            ->inventoryItems()
            ->orderBy('name')
            ->get();

        $lowStockCount = $items->filter->isLowStock()->count();

        return view('livewire.owner.inventory-manager', [
            'items' => $items,
            'lowStockCount' => $lowStockCount,
        ]);
    }
}
