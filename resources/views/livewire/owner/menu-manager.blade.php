<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Menu Manager</h1>
            <p class="mt-1 text-sm text-gray-500">Manage your categories, items, and their availability.</p>
        </div>
        <div class="flex items-center gap-3">
            <button wire:click="openCategoryModal" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-xl text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 cursor-pointer transition-all">
                <svg class="-ml-1 mr-2 h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Add Category
            </button>
            <button wire:click="openCreateModal" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-xl text-white bg-orange-600 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 cursor-pointer transition-all">
                <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Add New Item
            </button>
        </div>
    </div>

    <div class="space-y-8">
        @foreach($categories as $category)
            <div class="bg-white shadow-sm border border-gray-200 rounded-xl overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-900">{{ $category->name }}</h3>
                    <span class="text-sm text-gray-500">{{ $category->menuItems->count() }} items</span>
                </div>
                
                @if($category->menuItems->isEmpty())
                    <div class="p-6 text-center text-gray-500 text-sm italic">No items in this category.</div>
                @else
                    <ul role="list" class="divide-y divide-gray-100">
                        @foreach($category->menuItems as $item)
                            <li class="px-6 py-4 flex items-center justify-between hover:bg-gray-50 transition group">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-lg bg-gray-100 flex-shrink-0 overflow-hidden border border-gray-100">
                                        @if($item->image)
                                            <img src="{{ asset('storage/' . $item->image) }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex flex-col">
                                        <div class="flex items-center gap-2">
                                            <span class="text-sm font-bold text-gray-900">{{ $item->name }}</span>
                                            @if($item->is_veg)
                                                <span title="Vegetarian" class="inline-flex items-center justify-center w-4 h-4 border border-green-500 rounded-sm">
                                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                                                </span>
                                            @else
                                                <span title="Non-Vegetarian" class="inline-flex items-center justify-center w-4 h-4 border border-red-500 rounded-sm">
                                                    <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                                                </span>
                                            @endif
                                            @if($item->is_recommended)
                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-orange-100 text-orange-800 uppercase tracking-widest">★ Recommended</span>
                                            @endif
                                        </div>
                                        <div class="flex items-center gap-3 mt-0.5">
                                            <span class="text-sm font-black text-orange-600">₹{{ number_format($item->price, 2) }}</span>
                                            <span class="text-xs text-gray-400">⏱ {{ $item->preparation_time }}m</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-6">
                                    <!-- Availability Toggle -->
                                    <div class="flex items-center gap-3">
                                        <span class="text-[10px] font-extrabold uppercase tracking-widest {{ $item->availability_status === 'available' ? 'text-green-600' : 'text-red-600' }}">
                                            {{ $item->availability_status === 'available' ? 'In Stock' : 'Sold Out' }}
                                        </span>
                                        <button 
                                            wire:click="toggleAvailability({{ $item->id }})"
                                            class="relative inline-flex h-5 w-10 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none {{ $item->availability_status === 'available' ? 'bg-orange-600' : 'bg-gray-200' }}" 
                                            role="switch">
                                            <span aria-hidden="true" class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ $item->availability_status === 'available' ? 'translate-x-5' : 'translate-x-0' }}"></span>
                                        </button>
                                    </div>

                                    <!-- Edit / Delete -->
                                    <div class="flex items-center gap-2">
                                        <button wire:click="editItem({{ $item->id }})" class="p-1.5 text-gray-400 hover:text-orange-600 hover:bg-orange-50 rounded-lg transition-all" title="Edit Item">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                        </button>
                                        <button wire:confirm="Are you sure you want to delete this menu item?" wire:click="deleteItem({{ $item->id }})" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all" title="Delete Item">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endforeach
    </div>

    <!-- Create/Edit Modal -->
    @if($showModal)
    <div style="position:fixed;top:0;left:0;right:0;bottom:0;z-index:9999;display:flex;align-items:center;justify-content:center;">
        <div wire:click="closeModal" style="position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5);"></div>
        <div style="position:relative;z-index:10000;width:100%;max-width:550px;max-height:90vh;overflow-y:auto;margin:1rem;" class="bg-white rounded-2xl shadow-2xl">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-black text-gray-900">
                        {{ $editingItem ? 'Edit Menu Item' : 'Create New Menu Item' }}
                    </h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <div class="space-y-4">
                    <!-- Image Upload -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Item Image</label>
                        <div class="mt-2 flex items-center gap-4">
                            <div class="w-20 h-20 rounded-xl bg-gray-50 border-2 border-dashed border-gray-200 overflow-hidden flex items-center justify-center">
                                @if($image)
                                    <img src="{{ $image->temporaryUrl() }}" class="w-full h-full object-cover">
                                @elseif($existingImage)
                                    <img src="{{ asset('storage/' . $existingImage) }}" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                @endif
                            </div>
                            <div class="flex-1">
                                <input type="file" wire:model="image" class="block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
                                <p class="text-[10px] text-gray-400 mt-1">PNG, JPG, JPEG up to 1MB. Recommended square aspect ratio.</p>
                                <div wire:loading wire:target="image" class="text-xs text-orange-600 font-bold mt-1">Uploading...</div>
                            </div>
                        </div>
                        @error('image') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Category -->
                    <div>
                        <div class="flex items-center justify-between">
                            <label class="block text-sm font-bold text-gray-700">Category</label>
                            <button type="button" wire:click="openCategoryModal" class="text-xs font-bold text-orange-600 hover:text-orange-500 cursor-pointer">
                                ＋ Add Category
                            </button>
                        </div>
                        <select wire:model="category_id" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
                            <option value="">Select a Category</option>
                            @foreach($allCategories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Name & Price -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Item Name</label>
                            <input type="text" wire:model="name" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm" placeholder="e.g. Masala Dosa">
                            @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Price (₹)</label>
                            <input type="number" step="0.01" wire:model="price" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
                            @error('price') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Description</label>
                        <textarea wire:model="description" rows="3" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm" placeholder="Briefly describe the item..."></textarea>
                        @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Options -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Type</label>
                            <div class="mt-2 flex items-center gap-4">
                                <label class="inline-flex items-center cursor-pointer">
                                    <input type="radio" wire:model="is_veg" value="1" class="text-orange-600 focus:ring-orange-500 h-4 w-4">
                                    <span class="ml-2 text-sm font-medium text-gray-700">Veg</span>
                                </label>
                                <label class="inline-flex items-center cursor-pointer">
                                    <input type="radio" wire:model="is_veg" value="0" class="text-orange-600 focus:ring-orange-500 h-4 w-4">
                                    <span class="ml-2 text-sm font-medium text-gray-700">Non-Veg</span>
                                </label>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Preparation (mins)</label>
                            <input type="number" wire:model="preparation_time" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
                            @error('preparation_time') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Status & Recommended -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Status</label>
                            <select wire:model="availability_status" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
                                <option value="available">Available (In Stock)</option>
                                <option value="out_of_stock">Out of Stock</option>
                            </select>
                        </div>
                        <div class="flex items-center pt-6">
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" wire:model="is_recommended" class="rounded border-gray-300 text-orange-600 shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-500 focus:ring-opacity-50">
                                <span class="ml-2 text-sm font-bold text-gray-700 uppercase tracking-widest text-[10px]">Mark as Star Product</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-4 flex flex-row-reverse gap-3 rounded-b-2xl">
                <button wire:click="save" class="inline-flex justify-center rounded-xl border border-transparent shadow-sm px-6 py-2 bg-orange-600 text-sm font-bold text-white hover:bg-orange-700 transition-all">
                    {{ $editingItem ? 'Update Item' : 'Create Item' }}
                </button>
                <button wire:click="closeModal" class="inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-6 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Cancel
                </button>
            </div>
        </div>
    </div>
    @endif

    <!-- Category Creation Modal Overlay -->
    @if($showCategoryModal)
    <div style="position:fixed;top:0;left:0;right:0;bottom:0;z-index:10001;display:flex;align-items:center;justify-content:center;">
        <div wire:click="closeCategoryModal" style="position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);"></div>
        
        <div style="position:relative;z-index:10002;width:100%;max-width:440px;max-height:90vh;overflow-y:auto;margin:1rem;" class="bg-white rounded-2xl shadow-2xl">
            <div class="p-6">
                <!-- Modal Title -->
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-black text-gray-900">
                        Create Menu Category
                    </h3>
                    <button type="button" wire:click="closeCategoryModal" class="text-gray-400 hover:text-gray-600 cursor-pointer">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Form Inputs -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Category Name *</label>
                        <input type="text" wire:model="category_name" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm" placeholder="e.g. Starters, Beverages, Pizzas">
                        @error('category_name') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700">Description <span class="text-gray-400 font-normal">(Optional)</span></label>
                        <textarea wire:model="category_description" rows="3" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm" placeholder="Briefly describe the category..."></textarea>
                        @error('category_description') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            
            <!-- Footer Actions -->
            <div class="bg-gray-50 px-6 py-4 flex flex-row-reverse gap-3 rounded-b-2xl">
                <button type="button" wire:click="saveCategory" class="inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2 bg-orange-600 text-sm font-bold text-white hover:bg-orange-700 cursor-pointer">
                    Create Category
                </button>
                <button type="button" wire:click="closeCategoryModal" class="inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 cursor-pointer">
                    Cancel
                </button>
            </div>
        </div>
    </div>
    @endif
</div>
