<div>
    @section('page-title', 'Subscription Plans')

    <!-- Flash message -->
    @if (session()->has('message'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-between">
            <span>{{ session('message') }}</span>
            <button class="text-emerald-400 hover:text-white" onclick="this.parentElement.remove()">✕</button>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="mb-6 p-4 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-400 flex items-center justify-between">
            <span>{{ session('error') }}</span>
            <button class="text-rose-400 hover:text-white" onclick="this.parentElement.remove()">✕</button>
        </div>
    @endif

    <div class="flex justify-between items-center mb-6">
        <p class="text-sm text-gray-400">Configure public subscription plans, price tiers, limit parameters, and features.</p>
        <button wire:click="openAddModal" class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold text-sm hover:bg-indigo-500 transition shadow-md shadow-indigo-600/10 flex items-center gap-2">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Create New Plan
        </button>
    </div>

    <!-- Plans Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($plans as $plan)
            <div class="bg-[#0e1322] border @if($plan->is_active) border-gray-800 hover:border-indigo-500/30 @else border-dashed border-gray-800 opacity-60 @endif rounded-2xl p-6 shadow-lg flex flex-col justify-between transition-all duration-300 relative">
                @if(!$plan->is_active)
                    <span class="absolute top-4 right-4 px-2 py-0.5 text-[9px] font-semibold bg-gray-800 text-gray-400 rounded-full border border-gray-700">
                        Draft/Inactive
                    </span>
                @endif

                <div>
                    <!-- Header -->
                    <div class="flex items-baseline gap-1">
                        <h3 class="text-lg font-bold text-white">{{ $plan->name }}</h3>
                    </div>
                    <div class="mt-2 flex items-baseline text-white">
                        <span class="text-3xl font-extrabold tracking-tight">₹{{ number_format($plan->price, 0) }}</span>
                        <span class="ml-1 text-sm font-semibold text-gray-400">/{{ $plan->interval }}</span>
                    </div>
                    <p class="mt-3 text-xs text-gray-400 leading-relaxed">{{ $plan->description ?: 'No description provided.' }}</p>

                    <!-- Features -->
                    <div class="mt-6 border-t border-gray-800/80 pt-6">
                        <span class="text-[10px] font-bold text-indigo-400 uppercase tracking-wider block mb-3">Included Features</span>
                        <ul class="space-y-2">
                            @forelse($plan->features as $feature)
                                <li class="flex items-start gap-2.5 text-xs text-gray-300">
                                    <svg class="h-4 w-4 text-emerald-400 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>{{ $feature->name }}</span>
                                </li>
                            @empty
                                <li class="text-xs text-gray-500 italic">No features included in this tier.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="mt-8 border-t border-gray-800/80 pt-4 flex items-center justify-between gap-3">
                    <button wire:click="toggleActive({{ $plan->id }})" class="text-xs font-semibold text-gray-400 hover:text-white transition">
                        {{ $plan->is_active ? 'Deactivate' : 'Activate' }}
                    </button>
                    <div class="flex gap-2">
                        <button wire:click="openEditModal({{ $plan->id }})" class="px-3 py-1.5 rounded-lg bg-gray-800 hover:bg-gray-700 text-xs font-semibold text-white transition">
                            Edit Plan
                        </button>
                        <button onclick="confirm('Are you sure you want to delete this subscription plan?') || event.stopImmediatePropagation()" wire:click="deletePlan({{ $plan->id }})" class="p-1.5 rounded-lg bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white transition">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Edit/Add Subscription Plan Modal -->
    <div x-data="{ open: @entangle('showEditModal') }" x-show="open" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto px-4" style="display: none;">
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="open = false"></div>
        
        <div class="bg-[#0e1424] border border-gray-800 rounded-2xl w-full max-w-xl overflow-hidden shadow-2xl relative z-10" x-show="open" x-transition>
            <div class="px-6 py-4 border-b border-gray-800 flex items-center justify-between bg-gray-900/50">
                <h3 class="text-base font-semibold text-white">
                    {{ $isEditing ? 'Modify Plan Settings' : 'Create New Subscription Plan' }}
                </h3>
                <button @click="open = false" class="text-gray-400 hover:text-white">✕</button>
            </div>

            <form wire:submit.prevent="savePlan">
                <div class="p-6 space-y-4 max-h-[60vh] overflow-y-auto">
                    <div class="grid grid-cols-2 gap-4">
                        <!-- Plan Name -->
                        <div class="space-y-1.5 col-span-2 sm:col-span-1">
                            <label class="text-xs font-semibold text-gray-400">Plan Name</label>
                            <input wire:model.live="name" type="text" placeholder="Enterprise Tier" class="w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white focus:border-indigo-500">
                            @error('name') <span class="text-xs text-rose-400">{{ $message }}</span> @enderror
                        </div>

                        <!-- Slug -->
                        <div class="space-y-1.5 col-span-2 sm:col-span-1">
                            <label class="text-xs font-semibold text-gray-400">Unique Slug</label>
                            <input wire:model="slug" type="text" placeholder="enterprise-tier" class="w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white focus:border-indigo-500">
                            @error('slug') <span class="text-xs text-rose-400">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <!-- Price -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold text-gray-400">Monthly Price (₹)</label>
                            <input wire:model="price" type="number" step="0.01" class="w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white focus:border-indigo-500">
                            @error('price') <span class="text-xs text-rose-400">{{ $message }}</span> @enderror
                        </div>

                        <!-- Interval -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold text-gray-400">Billing Interval</label>
                            <select wire:model="interval" class="w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white focus:border-indigo-500">
                                <option value="monthly">Monthly</option>
                                <option value="yearly">Yearly</option>
                            </select>
                            @error('interval') <span class="text-xs text-rose-400">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-semibold text-gray-400">Description</label>
                        <textarea wire:model="description" rows="2" placeholder="Describe the limits and tier parameters..." class="w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white focus:border-indigo-500"></textarea>
                        @error('description') <span class="text-xs text-rose-400">{{ $message }}</span> @enderror
                    </div>

                    <!-- Active status checkbox -->
                    <div class="flex items-center gap-3">
                        <button type="button" wire:click="$toggle('isActive')" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none {{ $isActive ? 'bg-indigo-600' : 'bg-gray-800' }}">
                            <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ $isActive ? 'translate-x-5' : 'translate-x-0' }}"></span>
                        </button>
                        <span class="text-xs font-semibold text-gray-300">Plan is active and purchasable</span>
                    </div>

                    <!-- Features Checklist -->
                    <div class="space-y-3 pt-3 border-t border-gray-800">
                        <span class="text-xs font-semibold text-white block">Assign Feature Permissions</span>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($features as $feature)
                                <label class="flex items-start gap-3 p-2 bg-gray-900/60 border border-gray-800/80 rounded-xl cursor-pointer hover:border-gray-700 transition">
                                    <input type="checkbox" wire:model="selectedFeatures" value="{{ $feature->id }}" class="mt-1 rounded bg-gray-950 border-gray-800 text-indigo-600 focus:ring-indigo-500 focus:ring-offset-gray-900">
                                    <div>
                                        <span class="text-xs font-semibold text-white block">{{ $feature->name }}</span>
                                        <span class="text-[10px] text-gray-500 block leading-tight">{{ $feature->description }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-gray-800 bg-gray-900/50 flex justify-end gap-2">
                    <button type="button" @click="open = false" class="px-4 py-2 text-sm font-semibold rounded-xl bg-gray-800 text-gray-300 hover:bg-gray-700 transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 text-sm font-semibold rounded-xl bg-indigo-600 text-white hover:bg-indigo-500 shadow-md shadow-indigo-600/10 transition">
                        {{ $isEditing ? 'Save Changes' : 'Create Plan' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
