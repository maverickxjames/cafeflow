<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Combo Offer Campaigns</h1>
            <p class="mt-1 text-sm text-gray-500">Create bundles and special deals to increase your average order value.</p>
        </div>
        <button wire:click="openCreateModal" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-orange-600 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
            Create New Combo
        </button>
    </div>

    <!-- Combo Grid -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($combos as $combo)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
            <div class="relative h-48 w-full bg-gray-100">
                @if($combo->image_path)
                    <img src="{{ Storage::url($combo->image_path) }}" alt="{{ $combo->name }}" class="w-full h-full object-cover">
                @else
                    <div class="flex items-center justify-center h-full text-gray-400">
                        <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    </div>
                @endif
                <div class="absolute top-2 right-2">
                    <button wire:click="toggleStatus({{ $combo->id }})" class="{{ $combo->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }} px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider border border-white shadow-sm">
                        {{ $combo->is_active ? 'Active' : 'Inactive' }}
                    </button>
                </div>
            </div>
            <div class="p-5">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">{{ $combo->name }}</h3>
                        <p class="text-xs text-gray-400 font-medium uppercase mt-1">{{ count($combo->menuItems) }} Items included</p>
                    </div>
                    <span class="text-xl font-black text-orange-600">₹{{ number_format($combo->price, 0) }}</span>
                </div>
                <p class="mt-3 text-sm text-gray-500 line-clamp-2">{{ $combo->description }}</p>
                
                <div class="mt-6 flex items-center justify-between gap-3">
                    <button wire:click="editCombo({{ $combo->id }})" class="flex-1 inline-flex justify-center items-center px-3 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50">
                        Edit Offer
                    </button>
                    <button wire:confirm="Are you sure you want to delete this combo?" wire:click="deleteCombo({{ $combo->id }})" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                    </button>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-orange-50 border-2 border-dashed border-orange-200 rounded-2xl p-12 text-center">
            <svg class="mx-auto h-12 w-12 text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
            <h3 class="mt-2 text-sm font-bold text-orange-900">No combo offers yet</h3>
            <p class="mt-1 text-sm text-orange-500">Start by creating your first bundle to boost your sales.</p>
            <div class="mt-6">
                <button wire:click="openCreateModal" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-orange-600 hover:bg-orange-700">
                    Create New Combo
                </button>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Modal -->
    @if($showModal)
    <div style="position:fixed;top:0;left:0;right:0;bottom:0;z-index:9999;display:flex;align-items:center;justify-content:center;">
        {{-- Backdrop --}}
        <div wire:click="closeModal" style="position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5);"></div>
        
        {{-- Dialog --}}
        <div style="position:relative;z-index:10000;width:100%;max-width:640px;max-height:90vh;overflow-y:auto;margin:1rem;" class="bg-white rounded-2xl shadow-2xl">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-black text-gray-900">
                        {{ $editingCombo ? 'Edit Combo Offer' : 'Create New Combo Offer' }}
                    </h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Combo Name</label>
                        <input type="text" wire:model="name" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm" placeholder="e.g. Weekend Family Feast">
                        @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Description</label>
                        <textarea wire:model="description" rows="3" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm" placeholder="What makes this combo special?"></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Combo Price (₹)</label>
                            <input type="number" wire:model="price" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm" placeholder="499">
                            @error('price') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Status</label>
                            <select wire:model="is_active" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Include Menu Items (Select at least 2)</label>
                        <div class="mt-2 grid grid-cols-2 gap-2 max-h-48 overflow-y-auto p-2 border border-gray-100 rounded-xl">
                            @foreach($allMenuItems as $item)
                            <label class="inline-flex items-center p-2 rounded-lg hover:bg-gray-50 cursor-pointer">
                                <input type="checkbox" wire:model="selectedItems" value="{{ $item->id }}" class="rounded border-gray-300 text-orange-600 focus:ring-orange-500">
                                <span class="ml-2 text-xs font-medium text-gray-700">{{ $item->name }}</span>
                            </label>
                            @endforeach
                        </div>
                        @error('selectedItems') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Combo Image (Optional)</label>
                        <input type="file" wire:model="image" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
                        @if ($image)
                            <img src="{{ $image->temporaryUrl() }}" class="mt-2 h-20 w-20 object-cover rounded-lg">
                        @endif
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-4 flex flex-row-reverse gap-3 rounded-b-2xl">
                <button wire:click="save" class="inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2 bg-orange-600 text-sm font-bold text-white hover:bg-orange-700">
                    {{ $editingCombo ? 'Update Combo' : 'Create Combo' }}
                </button>
                <button wire:click="closeModal" class="inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Cancel
                </button>
            </div>
        </div>
    </div>
    @endif
</div>
