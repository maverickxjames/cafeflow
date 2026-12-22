<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between border-b border-gray-200 pb-5">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Counter Order (POS)</h1>
            <p class="mt-1 text-sm text-gray-500">Quickly take, customize, and complete in-person counter orders.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('owner.orders') }}" class="inline-flex items-center justify-center gap-x-2 rounded-xl bg-white border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50 transition">
                ← Back to Live Orders
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        {{-- Left: Item Catalog (8 cols) --}}
        <div class="lg:col-span-7 xl:col-span-8 space-y-6">
            {{-- Search and Browse Controls --}}
            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm space-y-6">
                <div class="flex flex-col sm:flex-row gap-4">
                    <div class="relative flex-1">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                            <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input wire:model.live.debounce.300ms="searchQuery" type="search" placeholder="Type name, category, or description to search..."
                               class="block w-full rounded-xl border-0 py-3.5 pl-11 pr-4 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6">
                    </div>
                    <button wire:click="toggleShowAllMenu" 
                            class="inline-flex items-center justify-center gap-x-2 rounded-xl border px-5 py-3.5 text-sm font-bold shadow-sm transition
                            {{ $showAllMenu ? 'bg-orange-50 border-orange-200 text-orange-700 hover:bg-orange-100' : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50' }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                        <span>{{ $showAllMenu ? 'Hide Catalog' : 'Browse All Menu' }}</span>
                    </button>
                </div>

                {{-- Category Pills (Only show if browsing or category selected) --}}
                @if($showAllMenu || $selectedCategoryId)
                    <div class="flex flex-wrap gap-2.5 pt-6 pb-2 border-t border-gray-100 mt-2">
                        <button wire:click="selectCategory(null)" 
                                class="inline-flex items-center px-4.5 py-2.5 rounded-xl text-xs font-bold tracking-wide transition uppercase
                                {{ is_null($selectedCategoryId) ? 'bg-orange-600 text-white shadow-sm' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                            All Items
                        </button>
                        @foreach($categories as $category)
                            <button wire:click="selectCategory({{ $category->id }})" 
                                    class="inline-flex items-center px-4.5 py-2.5 rounded-xl text-xs font-bold tracking-wide transition uppercase
                                    {{ $selectedCategoryId === $category->id ? 'bg-orange-600 text-white shadow-sm' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                                {{ $category->name }}
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Menu Items List --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                @if($menuItems->isEmpty())
                    <div class="p-12 text-center space-y-4">
                        <div class="mx-auto h-16 w-16 text-orange-500 bg-orange-50 rounded-full flex items-center justify-center">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-gray-900">Search or Browse Menu</h3>
                            <p class="mt-1 text-sm text-gray-500 max-w-sm mx-auto">Start typing above to instantly search menu items, or click "Browse All Menu" to explore the full catalog by category.</p>
                        </div>
                        <div class="pt-2">
                            <button wire:click="toggleShowAllMenu" class="inline-flex items-center justify-center gap-x-2 rounded-xl bg-orange-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-orange-500 transition">
                                Browse All Menu
                            </button>
                        </div>
                    </div>
                @else
                    {{-- Compact Rows List --}}
                    <div class="divide-y divide-gray-100 max-h-[600px] overflow-y-auto">
                        @foreach($menuItems as $item)
                            <div class="flex items-center justify-between gap-4 p-4 hover:bg-gray-50/50 transition">
                                {{-- Item Details --}}
                                <div class="flex-1 min-w-0 space-y-1">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="inline-flex h-2.5 w-2.5 rounded-full {{ $item->is_veg ? 'bg-green-500' : 'bg-red-500' }}" title="{{ $item->is_veg ? 'Veg' : 'Non-Veg' }}"></span>
                                        <span class="font-bold text-gray-900 text-sm md:text-base leading-tight truncate">{{ $item->name }}</span>
                                        <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-0.5 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">
                                            {{ $item->category->name }}
                                        </span>
                                    </div>
                                    @if($item->description)
                                        <p class="text-xs text-gray-500 line-clamp-1 max-w-lg">{{ $item->description }}</p>
                                    @endif
                                    <div class="flex items-center gap-2 flex-wrap">
                                        @if($item->variants->isNotEmpty())
                                            <span class="inline-flex items-center rounded bg-indigo-50 px-1.5 py-0.5 text-[10px] font-bold text-indigo-700 ring-1 ring-inset ring-indigo-700/10">Options Available</span>
                                        @endif
                                        @if($item->addons->isNotEmpty())
                                            <span class="inline-flex items-center rounded bg-amber-50 px-1.5 py-0.5 text-[10px] font-bold text-amber-700 ring-1 ring-inset ring-amber-700/10">Addons Available</span>
                                        @endif
                                    </div>
                                </div>

                                {{-- Price & Add Action --}}
                                <div class="flex items-center gap-4 flex-shrink-0">
                                    <span class="text-base font-extrabold text-gray-900">₹{{ number_format($item->price, 2) }}</span>
                                    <button wire:click="addToCartDirect({{ $item->id }})" 
                                            class="inline-flex items-center justify-center gap-x-1.5 rounded-xl bg-orange-600 px-3.5 py-2 text-xs font-bold text-white shadow-sm hover:bg-orange-500 transition">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                        </svg>
                                        Add
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Right: Cart & Checkout (4 cols) --}}
        <div class="lg:col-span-5 xl:col-span-4 bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-6">
            <h2 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-3 flex items-center justify-between">
                <span>Selected Items</span>
                <span class="inline-flex items-center rounded-full bg-orange-50 px-2.5 py-0.5 text-xs font-bold text-orange-700 ring-1 ring-inset ring-orange-600/10">
                    {{ count($cart) }} Items
                </span>
            </h2>

            @if(empty($cart))
                <div class="py-12 text-center space-y-2">
                    <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                    </svg>
                    <p class="text-sm font-medium text-gray-500">Cart is empty</p>
                    <p class="text-xs text-gray-400">Click items in the menu to build order.</p>
                </div>
            @else
                {{-- Cart List --}}
                <div class="space-y-4 max-h-[300px] overflow-y-auto pr-1">
                    @foreach($cart as $key => $item)
                        <div class="flex items-start justify-between gap-4 p-3 rounded-xl bg-gray-50 border border-gray-100 transition">
                            <div class="flex-1 space-y-1">
                                <div class="font-bold text-sm text-gray-900">{{ $item['name'] }}</div>
                                @if($item['variant_name'] || !empty($item['addons']))
                                    <div class="text-xs text-gray-500 space-y-0.5">
                                        @if($item['variant_name'])
                                            <div>Size: <span class="font-semibold text-gray-700">{{ $item['variant_name'] }}</span></div>
                                        @endif
                                        @if(!empty($item['addons']))
                                            <div>Addons: <span class="font-semibold text-gray-700">{{ collect($item['addons'])->pluck('name')->implode(', ') }}</span></div>
                                        @endif
                                    </div>
                                @endif
                                @if($item['special_instructions'])
                                    <div class="text-xs italic text-orange-600 bg-orange-50 px-2 py-0.5 rounded-md inline-block">Note: {{ $item['special_instructions'] }}</div>
                                @endif
                                <div class="text-xs font-bold text-gray-700 mt-1">₹{{ number_format($item['price'], 2) }} x {{ $item['quantity'] }}</div>
                            </div>
                            
                            <div class="flex flex-col items-end justify-between gap-2">
                                <span class="text-sm font-extrabold text-gray-900">₹{{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                                <div class="flex items-center gap-1.5 bg-white border border-gray-200 rounded-lg p-0.5">
                                    <button wire:click="updateQuantity('{{ $key }}', -1)" class="p-1 text-gray-500 hover:bg-gray-100 rounded-md">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M18 12H6" /></svg>
                                    </button>
                                    <span class="text-xs font-bold text-gray-900 w-5 text-center">{{ $item['quantity'] }}</span>
                                    <button wire:click="updateQuantity('{{ $key }}', 1)" class="p-1 text-gray-500 hover:bg-gray-100 rounded-md">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Customer & Table Details --}}
            <div class="border-t border-gray-100 pt-5 space-y-4">
                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wide">Customer Details</h3>
                
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="c_name" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Name (Optional)</label>
                        <input wire:model="customerName" type="text" id="c_name" placeholder="John Doe"
                               class="block w-full rounded-lg border-0 py-2 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-xs">
                    </div>
                    <div>
                        <label for="c_phone" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Phone (Optional)</label>
                        <input wire:model="customerPhone" type="tel" id="c_phone" placeholder="9876543210"
                               class="block w-full rounded-lg border-0 py-2 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-xs">
                        @error('customerPhone') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label for="c_table" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Assign Table (Optional)</label>
                    <select wire:model="selectedTableId" id="c_table"
                            class="block w-full rounded-lg border-0 py-2 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-xs">
                        <option value="">Takeaway / Counter Delivery</option>
                        @foreach($tables as $table)
                            <option value="{{ $table->id }}">Table {{ $table->table_number }} (Cap: {{ $table->capacity }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Payment Information --}}
            <div class="border-t border-gray-100 pt-5 space-y-4">
                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wide">Payment Details</h3>

                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-gray-600 uppercase tracking-wide">Payment Status</span>
                    <div class="flex items-center gap-4">
                        <label class="flex items-center gap-1.5 cursor-pointer text-xs font-semibold text-gray-700">
                            <input type="radio" wire:model="paymentStatus" value="paid" class="accent-orange-600">
                            <span>Paid</span>
                        </label>
                        <label class="flex items-center gap-1.5 cursor-pointer text-xs font-semibold text-gray-700">
                            <input type="radio" wire:model="paymentStatus" value="unpaid" class="accent-orange-600">
                            <span>Unpaid</span>
                        </label>
                    </div>
                </div>

                @if($paymentStatus === 'paid')
                    <div>
                        <span class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Payment Mode</span>
                        <div class="grid grid-cols-4 gap-2">
                            @foreach(['cash' => 'Cash', 'upi' => 'UPI', 'card' => 'Card', 'rtc' => 'RTC'] as $key => $label)
                                <label class="flex flex-col items-center justify-center border rounded-xl py-2 px-1 cursor-pointer transition select-none
                                       {{ $paymentMode === $key ? 'border-orange-600 bg-orange-50/50 text-orange-700 font-bold' : 'border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                                    <input type="radio" wire:model="paymentMode" value="{{ $key }}" class="sr-only">
                                    <span class="text-xs">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div>
                    <label for="c_discount" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Custom Discount (₹)</label>
                    <input wire:model.live="discountAmount" type="number" step="any" min="0" id="c_discount" placeholder="0.00"
                           class="block w-full rounded-lg border-0 py-2 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-xs">
                    @error('discountAmount') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                </div>
            </div>

            {{-- Totals Summary --}}
            <div class="border-t border-gray-100 pt-5 bg-gray-50 -mx-6 -mb-6 p-6 rounded-b-2xl space-y-3">
                <div class="flex justify-between text-xs text-gray-500 font-medium">
                    <span>Subtotal</span>
                    <span>₹{{ number_format($this->subtotal, 2) }}</span>
                </div>
                
                @if($this->tax > 0)
                    <div class="flex justify-between text-xs text-gray-500 font-medium">
                        <span>Tax</span>
                        <span>₹{{ number_format($this->tax, 2) }}</span>
                    </div>
                @endif

                @if($this->serviceCharge > 0)
                    <div class="flex justify-between text-xs text-gray-500 font-medium">
                        <span>Service Charge</span>
                        <span>₹{{ number_format($this->serviceCharge, 2) }}</span>
                    </div>
                @endif

                @if($discountAmount > 0)
                    <div class="flex justify-between text-xs text-red-600 font-semibold">
                        <span>Discount</span>
                        <span>-₹{{ number_format($discountAmount, 2) }}</span>
                    </div>
                @endif

                <div class="flex justify-between items-baseline border-t border-gray-200/60 pt-3">
                    <span class="text-sm font-bold text-gray-900">Grand Total</span>
                    <span class="text-xl font-extrabold text-orange-600">₹{{ number_format($this->total, 2) }}</span>
                </div>

                {{-- Action Panel --}}
                <div class="grid grid-cols-2 gap-3 pt-4">
                    <button wire:click="$set('sendToKitchen', true); placeOrder()" 
                            class="inline-flex items-center justify-center gap-x-2 rounded-xl bg-white border border-indigo-200 px-4 py-3 text-xs font-bold text-indigo-700 shadow-sm hover:bg-indigo-50/50 transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                        </svg>
                        Send to Kitchen
                    </button>
                    
                    <button wire:click="$set('sendToKitchen', false); placeOrder()" 
                            class="inline-flex items-center justify-center gap-x-2 rounded-xl bg-orange-600 px-4 py-3 text-xs font-bold text-white shadow-sm hover:bg-orange-500 transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Complete & Pay
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Customize Modal --}}
    @if($customizingItem)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex min-h-screen items-end justify-center px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                {{-- Backdrop overlay --}}
                <div wire:click="closeCustomizeModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>

                <span class="hidden sm:inline-block sm:h-screen sm:align-middle" aria-hidden="true">&#8203;</span>

                {{-- Modal Box --}}
                <div class="relative inline-block transform overflow-hidden rounded-3xl bg-white text-left align-bottom shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:align-middle">
                    <div class="bg-white px-6 pt-6 pb-4 sm:p-6 sm:pb-4 space-y-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900" id="modal-title">{{ $customizingItem->name }}</h3>
                                <p class="text-xs text-gray-500 mt-1">₹{{ number_format($customizingItem->price, 2) }} base price</p>
                            </div>
                            <button wire:click="closeCustomizeModal" class="rounded-lg p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-500">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        {{-- Variant Select --}}
                        @if($customizingItem->variants->isNotEmpty())
                            <div class="space-y-3">
                                <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider">Choose Option</span>
                                <div class="space-y-2">
                                    @foreach($customizingItem->variants as $variant)
                                        <label class="flex items-center justify-between border rounded-xl p-3 cursor-pointer select-none transition
                                               {{ $selectedVariantId === $variant->id ? 'border-orange-500 bg-orange-50/50 text-orange-700 font-bold' : 'border-gray-200 hover:bg-gray-50' }}">
                                            <div class="flex items-center gap-2">
                                                <input type="radio" wire:model="selectedVariantId" value="{{ $variant->id }}" class="accent-orange-600">
                                                <span class="text-sm font-semibold">{{ $variant->name }}</span>
                                            </div>
                                            <span class="text-xs text-gray-500">
                                                @if($variant->price_adjustment > 0)
                                                    +₹{{ number_format($variant->price_adjustment, 2) }}
                                                @elseif($variant->price_adjustment < 0)
                                                    -₹{{ number_format(abs($variant->price_adjustment), 2) }}
                                                @endif
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Addons Checkbox list --}}
                        @if($customizingItem->addons->isNotEmpty())
                            <div class="space-y-3">
                                <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider">Select Addons (Optional)</span>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    @foreach($customizingItem->addons as $addon)
                                        <label class="flex items-center justify-between border rounded-xl p-3 cursor-pointer select-none transition
                                               {{ in_array($addon->id, $selectedAddonIds) ? 'border-orange-500 bg-orange-50/50 text-orange-700 font-bold' : 'border-gray-200 hover:bg-gray-50' }}">
                                            <div class="flex items-center gap-2">
                                                <input type="checkbox" wire:model="selectedAddonIds" value="{{ $addon->id }}" class="rounded text-orange-600 focus:ring-orange-500 accent-orange-600">
                                                <span class="text-xs font-semibold">{{ $addon->name }}</span>
                                            </div>
                                            <span class="text-xs text-gray-500">+₹{{ number_format($addon->price, 2) }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Instructions & Quantity --}}
                        <div class="space-y-4">
                            <div>
                                <label for="special_inst" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Special Instructions</label>
                                <textarea wire:model="itemSpecialInstructions" id="special_inst" rows="2" placeholder="E.g., extra spicy, no onions..."
                                          class="block w-full rounded-xl border-0 py-2 px-3 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-xs sm:leading-6"></textarea>
                            </div>

                            <div class="flex items-center justify-between bg-gray-50 p-4 rounded-xl">
                                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Quantity</span>
                                <div class="flex items-center gap-3 bg-white border border-gray-200 rounded-xl p-1">
                                    <button wire:click="itemQuantity = Math.max(1, itemQuantity - 1)" class="p-1.5 text-gray-500 hover:bg-gray-100 rounded-lg">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M18 12H6" /></svg>
                                    </button>
                                    <span class="text-sm font-bold text-gray-900 w-8 text-center">{{ $itemQuantity }}</span>
                                    <button wire:click="itemQuantity = itemQuantity + 1" class="p-1.5 text-gray-500 hover:bg-gray-100 rounded-lg">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Modal Footer --}}
                    <div class="bg-gray-50 px-6 py-4 sm:flex sm:flex-row-reverse sm:px-6 gap-3">
                        <button wire:click="addToCartCustomized" type="button" 
                                class="inline-flex w-full justify-center rounded-xl bg-orange-600 px-4 py-3 text-sm font-bold text-white shadow-sm hover:bg-orange-500 sm:ml-3 sm:w-auto transition">
                            Confirm Options
                        </button>
                        <button wire:click="closeCustomizeModal" type="button" 
                                class="mt-3 inline-flex w-full justify-center rounded-xl bg-white border border-gray-300 px-4 py-3 text-sm font-bold text-gray-700 shadow-sm hover:bg-gray-50 sm:mt-0 sm:w-auto transition">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
