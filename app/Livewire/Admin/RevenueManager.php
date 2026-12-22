<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Payment;
use App\Models\Expense;
use App\Models\Subscription;

#[Layout('layouts.admin')]
class RevenueManager extends Component
{
    use WithPagination;

    public string $search = '';
    public string $categoryFilter = 'all';

    // Modal
    public bool $showEditModal = false;
    public bool $isEditing = false;
    public ?int $selectedExpenseId = null;

    // Form fields
    public string $title = '';
    public string $amount = '';
    public string $category = 'hosting';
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
        $this->category = 'hosting';
        $this->expense_date = date('Y-m-d');
        $this->notes = '';
        $this->showEditModal = true;
    }

    public function openEditModal(int $id)
    {
        $this->resetValidation();
        $this->isEditing = true;
        $this->selectedExpenseId = $id;

        $expense = Expense::whereNull('restaurant_id')->findOrFail($id);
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

        $data = [
            'restaurant_id' => null, // Global platform expense
            'title' => $this->title,
            'amount' => $this->amount,
            'category' => $this->category,
            'expense_date' => $this->expense_date,
            'notes' => $this->notes ?: null,
        ];

        if ($this->isEditing && $this->selectedExpenseId) {
            Expense::whereNull('restaurant_id')->findOrFail($this->selectedExpenseId)->update($data);
            session()->flash('message', 'Platform expense updated successfully.');
        } else {
            Expense::create($data);
            session()->flash('message', 'Platform expense logged successfully.');
        }

        $this->showEditModal = false;
    }

    public function deleteExpense(int $id)
    {
        Expense::whereNull('restaurant_id')->findOrFail($id)->delete();
        session()->flash('message', 'Platform expense deleted successfully.');
    }

    public function render()
    {
        // 1. Calculate Gross Platform Revenue (sum of all active subscription plan prices)
        $grossRevenue = Subscription::where('status', 'active')
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>', now());
            })
            ->join('plans', 'subscriptions.plan_id', '=', 'plans.id')
            ->sum('plans.price');

        // 2. Calculate Total Platform Expenses (restaurant_id is null)
        $totalExpenses = Expense::whereNull('restaurant_id')->sum('amount');

        // 3. Calculate Net Profit
        $netProfit = $grossRevenue - $totalExpenses;

        // Query platform expenses for table view
        $query = Expense::whereNull('restaurant_id');

        if ($this->search) {
            $query->where('title', 'like', '%' . $this->search . '%');
        }

        if ($this->categoryFilter !== 'all') {
            $query->where('category', $this->categoryFilter);
        }

        $expenses = $query->latest('expense_date')->paginate(10);

        return view('livewire.admin.revenue-manager', [
            'grossRevenue' => $grossRevenue,
            'totalExpenses' => $totalExpenses,
            'netProfit' => $netProfit,
            'expenses' => $expenses,
        ]);
    }
}
