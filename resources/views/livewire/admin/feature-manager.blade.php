<div>
    @section('page-title', 'System Features')

    <!-- Flash message -->
    @if (session()->has('message'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-between">
            <span>{{ session('message') }}</span>
            <button class="text-emerald-400 hover:text-white" onclick="this.parentElement.remove()">✕</button>
        </div>
    @endif

    <!-- Controls Row -->
    <div class="flex flex-col md:flex-row gap-4 justify-between items-center bg-[#0e1322] border border-gray-800 rounded-2xl p-4 mb-6 shadow-lg">
        <!-- Search -->
        <div class="relative w-full md:w-80">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </span>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search by name, slug, group..." class="pl-10 w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white placeholder-gray-500 focus:border-indigo-500">
        </div>

        <!-- Add Feature button -->
        <button wire:click="openAddModal" class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold text-sm hover:bg-indigo-500 transition shadow-md shadow-indigo-600/10 flex items-center gap-2">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add New Feature
        </button>
    </div>

    <!-- Table -->
    <div class="bg-[#0e1322] border border-gray-800 rounded-2xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-800">
                <thead>
                    <tr class="bg-gray-900/50">
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Feature Detail</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Slug Key</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Group Classification</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider font-medium text-gray-400">Description</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider pr-6">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800/60">
                    @forelse($features as $feature)
                        <tr class="hover:bg-white/[0.01] transition-all">
                            <!-- Feature Detail -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="h-8 w-8 rounded-lg bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center font-bold text-indigo-400 text-xs">
                                        F
                                    </div>
                                    <div class="text-sm font-semibold text-white">{{ $feature->name }}</div>
                                </div>
                            </td>

                            <!-- Slug Key -->
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-300 font-mono">
                                {{ $feature->slug }}
                            </td>

                            <!-- Group -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                <span class="px-2 py-0.5 rounded bg-gray-800 text-gray-400 border border-gray-700 text-xs uppercase font-semibold">
                                    {{ $feature->group }}
                                </span>
                            </td>

                            <!-- Description -->
                            <td class="px-6 py-4 text-xs text-gray-400 max-w-sm whitespace-normal">
                                {{ $feature->description ?: 'No description' }}
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex justify-end gap-2">
                                    <button wire:click="openEditModal({{ $feature->id }})" class="p-2 rounded-lg bg-gray-800 text-gray-300 hover:text-white transition" title="Edit">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </button>
                                    <button onclick="confirm('Are you sure you want to delete this feature flag?') || event.stopImmediatePropagation()" wire:click="deleteFeature({{ $feature->id }})" class="p-2 rounded-lg bg-rose-500/10 text-rose-400 hover:bg-rose-500 hover:text-white transition" title="Delete">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500">No feature flags registered.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Edit/Add Feature Modal -->
    <div x-data="{ open: @entangle('showEditModal') }" x-show="open" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto px-4" style="display: none;">
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="open = false"></div>
        
        <div class="bg-[#0e1424] border border-gray-800 rounded-2xl w-full max-w-md overflow-hidden shadow-2xl relative z-10" x-show="open" x-transition>
            <div class="px-6 py-4 border-b border-gray-800 flex items-center justify-between bg-gray-900/50">
                <h3 class="text-base font-semibold text-white">
                    {{ $isEditing ? 'Modify Feature Details' : 'Create New System Feature' }}
                </h3>
                <button @click="open = false" class="text-gray-400 hover:text-white">✕</button>
            </div>

            <form wire:submit.prevent="saveFeature">
                <div class="p-6 space-y-4">
                    <!-- Feature Name -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-semibold text-gray-400">Feature Name</label>
                        <input wire:model.live="name" type="text" placeholder="Advanced Sales Reports" class="w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white focus:border-indigo-500">
                        @error('name') <span class="text-xs text-rose-400">{{ $message }}</span> @enderror
                    </div>

                    <!-- Slug Key -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-semibold text-gray-400">Unique Slug Key</label>
                        <input wire:model="slug" type="text" placeholder="analytics.sales" class="w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white focus:border-indigo-500">
                        @error('slug') <span class="text-xs text-rose-400">{{ $message }}</span> @enderror
                    </div>

                    <!-- Group -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-semibold text-gray-400">Group Classification</label>
                        <select wire:model="group" class="w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white focus:border-indigo-500">
                            <option value="management">Management & Operations</option>
                            <option value="marketing">Marketing & Promotions</option>
                            <option value="analytics">Analytics & Reports</option>
                            <option value="billing">Billing & Taxes</option>
                        </select>
                        @error('group') <span class="text-xs text-rose-400">{{ $message }}</span> @enderror
                    </div>

                    <!-- Description -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-semibold text-gray-400">Description</label>
                        <textarea wire:model="description" rows="3" placeholder="Explain what permission this toggle grants to restaurants..." class="w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white focus:border-indigo-500"></textarea>
                        @error('description') <span class="text-xs text-rose-400">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-gray-800 bg-gray-900/50 flex justify-end gap-2">
                    <button type="button" @click="open = false" class="px-4 py-2 text-sm font-semibold rounded-xl bg-gray-800 text-gray-300 hover:bg-gray-700 transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 text-sm font-semibold rounded-xl bg-indigo-600 text-white hover:bg-indigo-500 shadow-md shadow-indigo-600/10 transition">
                        {{ $isEditing ? 'Save Changes' : 'Create Feature' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
