<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Models\Table;

#[Layout('layouts.owner')]
#[Title('Tables & QR Codes')]
class TableManager extends Component
{
    public $showModal = false;
    public $editingTable = null;

    // Form fields
    public $table_number = '';
    public $name = '';
    public $capacity = 4;
    public $status = 'available';

    protected function rules()
    {
        $restaurant = auth()->user()->currentRestaurant();
        $tableId = $this->editingTable ? $this->editingTable->id : 'NULL';
        
        return [
            'table_number' => "required|string|max:20|unique:tables,table_number,{$tableId},id,restaurant_id,{$restaurant->id}",
            'name' => 'nullable|string|max:255',
            'capacity' => 'required|integer|min:1|max:50',
            'status' => 'required|in:available,occupied,reserved,inactive',
        ];
    }

    protected $messages = [
        'table_number.unique' => 'This table number is already registered for your restaurant.',
    ];

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function editTable($tableId)
    {
        $restaurant = auth()->user()->currentRestaurant();
        $table = Table::where('restaurant_id', $restaurant->id)->findOrFail($tableId);
        
        $this->editingTable = $table;
        $this->table_number = $table->table_number;
        $this->name = $table->name;
        $this->capacity = $table->capacity;
        $this->status = $table->status;
        
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset(['table_number', 'name', 'capacity', 'status', 'editingTable']);
        $this->capacity = 4;
        $this->status = 'available';
    }

    public function save()
    {
        $this->validate();
        $restaurant = auth()->user()->currentRestaurant();

        $data = [
            'restaurant_id' => $restaurant->id,
            'table_number' => $this->table_number,
            'name' => $this->name ?: "Table {$this->table_number}",
            'capacity' => $this->capacity,
            'status' => $this->status,
        ];

        if ($this->editingTable) {
            $this->editingTable->update($data);
            $message = "Table {$this->table_number} updated successfully!";
        } else {
            Table::create($data);
            $message = "Table {$this->table_number} created successfully!";
        }

        $this->closeModal();
        $this->dispatch('notify', message: $message);
    }

    public function deleteTable($tableId)
    {
        $restaurant = auth()->user()->currentRestaurant();
        $table = Table::where('restaurant_id', $restaurant->id)->findOrFail($tableId);

        // Check if there are active orders
        if ($table->activeOrders()->exists()) {
            $this->dispatch('notify', message: "Cannot delete Table {$table->table_number} while it has active orders!", type: 'error');
            return;
        }

        $table_num = $table->table_number;
        $table->delete();
        $this->dispatch('notify', message: "Table {$table_num} deleted successfully!");
    }

    public function toggleStatus($tableId)
    {
        $restaurant = auth()->user()->currentRestaurant();
        $table = Table::where('restaurant_id', $restaurant->id)->findOrFail($tableId);
        
        $table->status = $table->status === 'available' ? 'occupied' : 'available';
        $table->save();

        $this->dispatch('notify', message: "Table {$table->table_number} status updated to {$table->status}!");
    }

    public function regenerateQr($tableId)
    {
        $restaurant = auth()->user()->currentRestaurant();
        $table = Table::where('restaurant_id', $restaurant->id)->findOrFail($tableId);
        
        $table->regenerateToken();
        $this->dispatch('notify', message: "QR Code token for Table {$table->table_number} regenerated successfully!");
    }

    public function render()
    {
        $restaurant = auth()->user()->currentRestaurant();
        
        $tables = $restaurant->tables()
            ->orderByRaw('CAST(table_number AS UNSIGNED) ASC')
            ->orderBy('table_number')
            ->get();

        return view('livewire.owner.table-manager', [
            'tables' => $tables,
            'restaurant' => $restaurant,
        ]);
    }
}
