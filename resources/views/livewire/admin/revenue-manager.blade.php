<div>
    @section('page-title', 'Platform Revenue & Expenses')

    <!-- Flash message -->
    @if (session()->has('message'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-between">
            <span>{{ session('message') }}</span>
            <button class="text-emerald-400 hover:text-white" onclick="this.parentElement.remove()">✕</button>
        </div>
    @endif

    <!-- Financial Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <!-- Gross Revenue -->
        <div class="bg-[#0e1322] border border-gray-800 rounded-2xl p-6 shadow-lg relative overflow-hidden group">
            <div class="absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r from-emerald-500 to-teal-500"></div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block">Gross Platform Revenue</span>
                <span class="p-2 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <span class="text-3xl font-extrabold text-white block mt-4 select-all">₹{{ number_format($grossRevenue, 2) }}</span>
            <span class="text-[10px] text-gray-500 block mt-1">Aggregated from all completed orders</span>
        </div>

        <!-- Total Expenses -->
        <div class="bg-[#0e1322] border border-gray-800 rounded-2xl p-6 shadow-lg relative overflow-hidden group">
            <div class="absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r from-rose-500 to-amber-500"></div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block">Platform Expenses</span>
                <span class="p-2 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <span class="text-3xl font-extrabold text-white block mt-4 select-all">₹{{ number_format($totalExpenses, 2) }}</span>
            <span class="text-[10px] text-gray-500 block mt-1">Total server, API, and admin costs</span>
        </div>

        <!-- Net Profit -->
        <div class="bg-[#0e1322] border border-gray-800 rounded-2xl p-6 shadow-lg relative overflow-hidden group">
            <div class="absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r from-indigo-500 to-purple-500"></div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block">Net Platform Profit</span>
                <span class="p-2 rounded-xl bg-indigo-500/10 border border-indigo-500/20 text-indigo-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                </span>
            </div>
            <span class="text-3xl font-extrabold block mt-4 select-all @if($netProfit >= 0) text-indigo-400 @else text-rose-400 @endif">
                ₹{{ number_format($netProfit, 2) }}
            </span>
            <span class="text-[10px] text-gray-500 block mt-1">Gross Revenue minus Platform Expenses</span>
        </div>
    </div>

    <!-- Controls Row -->
    <div class="flex flex-col md:flex-row gap-4 justify-between items-center bg-[#0e1322] border border-gray-800 rounded-2xl p-4 mb-6 shadow-lg">
        <!-- Search -->
        <div class="relative w-full md:w-80">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </span>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search expense title..." class="pl-10 w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white placeholder-gray-500 focus:border-indigo-500">
        </div>

        <div class="flex items-center gap-3 w-full md:w-auto justify-end">
            <!-- Category Filter -->
            <select wire:model.live="categoryFilter" class="bg-gray-900 border-gray-800 rounded-xl text-xs text-white py-2 px-3 focus:border-indigo-500">
                <option value="all">All Categories</option>
                <option value="hosting">Hosting & Server</option>
                <option value="marketing">Marketing & Sales</option>
                <option value="salaries">Salaries & Contractor</option>
                <option value="rent">Rent & Office</option>
                <option value="utilities">Utilities & Tech stack</option>
                <option value="other">Other Expenses</option>
            </select>

            <!-- Add button -->
            <button wire:click="openAddModal" class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold text-sm hover:bg-indigo-500 transition shadow-md shadow-indigo-600/10 flex items-center gap-2">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Log Expense
            </button>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-[#0e1322] border border-gray-800 rounded-2xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-800">
                <thead>
                    <tr class="bg-gray-900/50">
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Expense Details</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Category</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Date Logged</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Amount</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Notes</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider pr-6">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800/60">
                    @forelse($expenses as $exp)
                        <tr class="hover:bg-white/[0.01] transition-all">
                            <!-- Title -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-white">
                                {{ $exp->title }}
                            </td>

                            <!-- Category -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded bg-gray-800 text-gray-300 border border-gray-700 text-xs font-medium uppercase">
                                    {{ $exp->category }}
                                </span>
                            </td>

                            <!-- Date -->
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-400">
                                {{ $exp->expense_date->format('M d, Y') }}
                            </td>

                            <!-- Amount -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-rose-400">
                                ₹{{ number_format($exp->amount, 2) }}
                            </td>

                            <!-- Notes -->
                            <td class="px-6 py-4 text-xs text-gray-400 max-w-xs truncate">
                                {{ $exp->notes ?: 'N/A' }}
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex justify-end gap-2">
                                    <button wire:click="openEditModal({{ $exp->id }})" class="p-2 rounded-lg bg-gray-800 text-gray-300 hover:text-white transition">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </button>
                                    <button onclick="confirm('Are you sure you want to delete this platform expense?') || event.stopImmediatePropagation()" wire:click="deleteExpense({{ $exp->id }})" class="p-2 rounded-lg bg-rose-500/10 text-rose-400 hover:bg-rose-500 hover:text-white transition">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">No platform expenses recorded.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-6 border-t border-gray-800">
            {{ $expenses->links() }}
        </div>
    </div>

    <!-- Edit/Add Modal -->
    <div x-data="{ open: @entangle('showEditModal') }" x-show="open" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto px-4" style="display: none;">
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="open = false"></div>
        
        <div class="bg-[#0e1424] border border-gray-800 rounded-2xl w-full max-w-md overflow-hidden shadow-2xl relative z-10" x-show="open" x-transition>
            <div class="px-6 py-4 border-b border-gray-800 flex items-center justify-between bg-gray-900/50">
                <h3 class="text-base font-semibold text-white">
                    {{ $isEditing ? 'Edit Platform Expense' : 'Log Platform Expense' }}
                </h3>
                <button @click="open = false" class="text-gray-400 hover:text-white">✕</button>
            </div>

            <form wire:submit.prevent="saveExpense">
                <div class="p-6 space-y-4">
                    <!-- Title -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-semibold text-gray-400">Expense Title</label>
                        <input wire:model="title" type="text" placeholder="AWS Servers - May 2026" class="w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white focus:border-indigo-500">
                        @error('title') <span class="text-xs text-rose-400">{{ $message }}</span> @enderror
                    </div>

                    <!-- Amount -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-semibold text-gray-400">Amount (INR)</label>
                        <input wire:model="amount" type="number" step="0.01" placeholder="4500.00" class="w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white focus:border-indigo-500">
                        @error('amount') <span class="text-xs text-rose-400">{{ $message }}</span> @enderror
                    </div>

                    <!-- Category -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-semibold text-gray-400">Category</label>
                        <select wire:model="category" class="w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white focus:border-indigo-500">
                            <option value="hosting">Hosting & Server</option>
                            <option value="marketing">Marketing & Sales</option>
                            <option value="salaries">Salaries & Contractor</option>
                            <option value="rent">Rent & Office</option>
                            <option value="utilities">Utilities & Tech stack</option>
                            <option value="other">Other Expenses</option>
                        </select>
                        @error('category') <span class="text-xs text-rose-400">{{ $message }}</span> @enderror
                    </div>

                    <!-- Date -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-semibold text-gray-400">Expense Date</label>
                        <input wire:model="expense_date" type="date" class="w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white focus:border-indigo-500">
                        @error('expense_date') <span class="text-xs text-rose-400">{{ $message }}</span> @enderror
                    </div>

                    <!-- Notes -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-semibold text-gray-400">Notes (Optional)</label>
                        <textarea wire:model="notes" rows="3" placeholder="Additional details..." class="w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white focus:border-indigo-500"></textarea>
                        @error('notes') <span class="text-xs text-rose-400">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-gray-800 bg-gray-900/50 flex justify-end gap-2">
                    <button type="button" @click="open = false" class="px-4 py-2 text-sm font-semibold rounded-xl bg-gray-800 text-gray-300 hover:bg-gray-700 transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 text-sm font-semibold rounded-xl bg-indigo-600 text-white hover:bg-indigo-500 shadow-md shadow-indigo-600/10 transition">
                        {{ $isEditing ? 'Save Changes' : 'Log Expense' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
