<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Expense;

#[Layout('layouts.owner')]
class ExpenseManager extends Component
{
    use WithPagination;

    public string $search = '';
    public string $categoryFilter = 'all';

    // Modal state
    public bool $showEditModal = false;
    public bool $isEditing = false;
    public ?int $selectedExpenseId = null;

    // Form fields
    public string $title = '';
    public string $amount = '';
    public string $category = 'inventory';
    public string $expense_date = '';
    public string $notes = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'categoryFilter' => ['except' => 'all'],
    ];

    public function mount()
    {
        $this->expense_date = date('Y-m-d');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter()
    {
        $this->resetPage();
    }

    public function openAddModal()
    {
        $this->resetValidation();
        $this->isEditing = false;
        $this->selectedExpenseId = null;
        $this->title = '';
        $this->amount = '';
        $this->category = 'inventory';
        $this->expense_date = date('Y-m-d');
        $this->notes = '';
        $this->showEditModal = true;
    }

    public function openEditModal(int $id)
    {
        $this->resetValidation();
        $this->isEditing = true;
        $this->selectedExpenseId = $id;

        $restaurant = auth()->user()->currentRestaurant();
        $expense = Expense::where('restaurant_id', $restaurant->id)->findOrFail($id);

        $this->title = $expense->title;
        $this->amount = (string) $expense->amount;
        $this->category = $expense->category;
        $this->expense_date = $expense->expense_date->format('Y-m-d');
        $this->notes = $expense->notes ?: '';

        $this->showEditModal = true;
    }

    public function saveExpense()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'category' => 'required|string|max:100',
            'expense_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $restaurant = auth()->user()->currentRestaurant();

        $data = [
            'restaurant_id' => $restaurant->id,
            'title' => $this->title,
            'amount' => $this->amount,
            'category' => $this->category,
            'expense_date' => $this->expense_date,
            'notes' => $this->notes ?: null,
        ];

        if ($this->isEditing && $this->selectedExpenseId) {
            Expense::where('restaurant_id', $restaurant->id)
                ->findOrFail($this->selectedExpenseId)
                ->update($data);
            session()->flash('message', 'Expense updated successfully.');
        } else {
            Expense::create($data);
            session()->flash('message', 'Expense logged successfully.');
        }

        $this->showEditModal = false;
    }

    public function deleteExpense(int $id)
    {
        $restaurant = auth()->user()->currentRestaurant();
        Expense::where('restaurant_id', $restaurant->id)->findOrFail($id)->delete();
        session()->flash('message', 'Expense deleted successfully.');
    }

    public function render()
    {
        $restaurant = auth()->user()->currentRestaurant();

        // Calculations for restaurant operating stats
        $totalExpenses = Expense::where('restaurant_id', $restaurant->id)->sum('amount');
        
        $query = Expense::where('restaurant_id', $restaurant->id);

        if ($this->search) {
            $query->where('title', 'like', '%' . $this->search . '%');
        }

        if ($this->categoryFilter !== 'all') {
            $query->where('category', $this->categoryFilter);
        }

        $expenses = $query->latest('expense_date')->paginate(10);

        return view('livewire.owner.expense-manager', [
            'totalExpenses' => $totalExpenses,
            'expenses' => $expenses,
        ]);
    }
}
