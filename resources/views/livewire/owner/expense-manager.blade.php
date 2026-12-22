<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Operating Expenses</h1>
            <p class="mt-1 text-sm text-gray-500">Log and manage restaurant expenses (inventory purchases, utilities, payroll, and marketing) to calculate net profit margins.</p>
        </div>
        <button wire:click="openAddModal" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-xl text-white bg-orange-600 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-colors">
            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            Log Operating Expense
        </button>
    </div>

    <!-- Flash message -->
    @if (session()->has('message'))
        <div class="p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 flex items-center justify-between shadow-sm">
            <span class="text-sm font-semibold">{{ session('message') }}</span>
            <button class="text-green-500 hover:text-green-800" onclick="this.parentElement.remove()">✕</button>
        </div>
    @endif

    <!-- Finance cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm relative overflow-hidden">
            <div class="absolute inset-x-0 bottom-0 h-1 bg-orange-500"></div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block">Logged Operating Expenses</span>
                <span class="p-2 rounded-lg bg-orange-50 text-orange-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </span>
            </div>
            <span class="text-3xl font-extrabold text-gray-900 block mt-4 select-all">₹{{ number_format($totalExpenses, 2) }}</span>
            <span class="text-xs text-gray-400 block mt-1">Aggregated across all logged expense records</span>
        </div>
    </div>

    <!-- Filters Row -->
    <div class="flex flex-col sm:flex-row gap-4 items-center justify-between bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
        <!-- Search -->
        <div class="relative w-full sm:w-72">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </span>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search expense title..." class="pl-10 w-full border-gray-300 rounded-xl text-sm focus:ring-orange-500 focus:border-orange-500 placeholder-gray-400 shadow-sm">
        </div>

        <!-- Filter -->
        <select wire:model.live="categoryFilter" class="w-full sm:w-auto border-gray-300 rounded-xl text-sm focus:ring-orange-500 focus:border-orange-500 shadow-sm">
            <option value="all">All Categories</option>
            <option value="inventory">Raw Inventory / Stock</option>
            <option value="salaries">Staff Salaries & Payroll</option>
            <option value="rent">Rent & Maintenance</option>
            <option value="utilities">Utilities (Water, Electricity, Gas)</option>
            <option value="marketing">Marketing & Ad Campaigns</option>
            <option value="other">Other Expenses</option>
        </select>
    </div>

    <!-- Table -->
    <div class="bg-white shadow-sm rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Expense Item</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Category</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Date Logged</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Amount</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Notes</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider pr-6">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($expenses as $exp)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                {{ $exp->title }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-xs">
                                <span class="px-2.5 py-0.5 rounded-full font-bold bg-orange-100 text-orange-800 uppercase">
                                    {{ $exp->category }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $exp->expense_date->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-extrabold text-orange-600">
                                ₹{{ number_format($exp->amount, 2) }}
                            </td>
                            <td class="px-6 py-4 text-xs text-gray-500 max-w-xs truncate">
                                {{ $exp->notes ?: 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <button wire:click="openEditModal({{ $exp->id }})" class="text-orange-600 hover:text-orange-900 font-bold">Edit</button>
                                <button onclick="confirm('Delete this operating expense?') || event.stopImmediatePropagation()" wire:click="deleteExpense({{ $exp->id }})" class="text-red-600 hover:text-red-900 font-bold">Delete</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                                <h3 class="mt-2 text-sm font-bold text-gray-900">No expenses recorded</h3>
                                <p class="mt-1 text-xs text-gray-500">Start logging operational costs to see net profits.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $expenses->links() }}
        </div>
    </div>

    <!-- Edit/Add Modal overlay style matching index layouts -->
    @if($showEditModal)
    <div style="position:fixed;top:0;left:0;right:0;bottom:0;z-index:9999;display:flex;align-items:center;justify-content:center;">
        <div wire:click="$set('showEditModal', false)" style="position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5);backdrop-filter:blur(2px);"></div>
        <div style="position:relative;z-index:10000;width:100%;max-width:480px;max-height:90vh;overflow-y:auto;margin:1rem;" class="bg-white rounded-2xl shadow-2xl">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6 border-b border-gray-150 pb-3">
                    <h3 class="text-xl font-bold text-gray-900">
                        {{ $isEditing ? 'Edit Expense Record' : 'Log Operating Expense' }}
                    </h3>
                    <button wire:click="$set('showEditModal', false)" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <form wire:submit.prevent="saveExpense" class="space-y-4">
                    <!-- Title -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Expense Title</label>
                        <input type="text" wire:model="title" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm" placeholder="e.g. Milk & Veggies purchase">
                        @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Amount -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Amount (INR)</label>
                        <input type="number" step="0.01" wire:model="amount" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm" placeholder="e.g. 1500.00">
                        @error('amount') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Category -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Category</label>
                        <select wire:model="category" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
                            <option value="inventory">Raw Inventory / Stock</option>
                            <option value="salaries">Staff Salaries & Payroll</option>
                            <option value="rent">Rent & Maintenance</option>
                            <option value="utilities">Utilities (Water, Electricity, Gas)</option>
                            <option value="marketing">Marketing & Ad Campaigns</option>
                            <option value="other">Other Expenses</option>
                        </select>
                        @error('category') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Date -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Expense Date</label>
                        <input type="date" wire:model="expense_date" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
                        @error('expense_date') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Notes -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Notes (Optional)</label>
                        <textarea wire:model="notes" rows="3" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm" placeholder="Any extra information..."></textarea>
                        @error('notes') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Actions -->
                    <div class="bg-gray-50 -mx-6 -mb-6 px-6 py-4 flex flex-row-reverse gap-3 rounded-b-2xl mt-6 border-t border-gray-150">
                        <button type="submit" class="inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2 bg-orange-600 text-sm font-bold text-white hover:bg-orange-700 focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-colors">
                            {{ $isEditing ? 'Save Changes' : 'Log Expense' }}
                        </button>
                        <button type="button" wire:click="$set('showEditModal', false)" class="inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>
