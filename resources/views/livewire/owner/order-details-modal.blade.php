<div>
    <div x-data="{ open: @entangle('showOrderDetails') }"
         x-cloak>
         
        {{-- Background backdrop --}}
        <div x-show="open"
             style="display: none; position: fixed; inset: 0; background-color: rgba(17, 24, 39, 0.8); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px); z-index: 90; pointer-events: auto;"
             x-transition:enter="ease-in-out duration-500"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in-out duration-500"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="open = false"></div>

        {{-- Slide-over panel container --}}
        <div x-show="open"
             style="display: none; position: fixed; top: 0; bottom: 0; right: 0; z-index: 100; width: 100vw; max-width: 42rem; height: 100%; pointer-events: auto;"
             x-transition:enter="transform transition ease-in-out duration-500"
             x-transition:enter-start="translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transform transition ease-in-out duration-500"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="translate-x-full">
             
            @if($selectedOrder)
            <div style="display: flex; height: 100%; flex-direction: column; background-color: #f9fafb; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); overflow-y: auto; width: 100%; position: relative;">
                
                {{-- Header --}}
                <div class="bg-white px-6 py-6 border-b border-gray-200 sticky top-0 z-10">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <h2 class="text-2xl font-extrabold text-gray-900" id="slide-over-title">Order #{{ $selectedOrder->order_number }}</h2>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-orange-100 text-orange-800">
                                @if($selectedOrder->table)
                                    🍽️ Dine In (Table {{ $selectedOrder->table->table_number }})
                                @else
                                    🛍️ Takeaway
                                @endif
                            </span>
                        </div>
                        <button @click="open = false" type="button" class="rounded-md bg-gray-100 p-2 text-gray-500 hover:text-gray-900 hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-orange-500 transition-colors">
                            <span class="sr-only">Close panel</span>
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div class="mt-4 flex justify-between items-center text-sm text-gray-500">
                        <div>
                            @if($selectedOrder->customer)
                                <span class="font-bold text-gray-700">Customer:</span> {{ $selectedOrder->customer->name }} ({{ $selectedOrder->customer->phone }})
                            @else
                                <span class="font-bold text-gray-700">Customer:</span> Guest
                            @endif
                        </div>
                        <div>
                            <span class="font-bold text-gray-700">Placed:</span> {{ $selectedOrder->created_at->format('M d, Y h:i A') }}
                        </div>
                    </div>
                </div>

                <div class="flex-1 px-6 py-6 space-y-6">
                    
                    {{-- Status Timeline --}}
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-bold text-gray-900">Set Order Status</h3>
                            <div class="text-sm font-bold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full border border-indigo-100">
                                Current: {{ ucfirst($selectedOrder->status) }}
                            </div>
                        </div>
                        
                        @php
                            $statuses = [
                                'pending' => 'Order Placed',
                                'accepted' => 'Order Confirmed',
                                'preparing' => 'Preparing',
                                'ready' => 'Ready',
                                'served' => 'Served'
                            ];
                            $currentIndex = array_search($selectedOrder->status, array_keys($statuses));
                            if ($currentIndex === false && $selectedOrder->status === 'completed') {
                                $currentIndex = 5; // All done
                            }
                        @endphp

                        <div class="relative flex justify-between items-center mb-8">
                            <div class="absolute left-0 top-1/2 transform -translate-y-1/2 w-full h-1 bg-gray-200 rounded-full z-0"></div>
                            <div class="absolute left-0 top-1/2 transform -translate-y-1/2 h-1 bg-indigo-500 rounded-full z-0 transition-all duration-500" style="width: {{ ($currentIndex / (count($statuses) - 1)) * 100 }}%"></div>
                            
                            @foreach($statuses as $key => $label)
                                @php $index = array_search($key, array_keys($statuses)); @endphp
                                <div class="relative z-10 flex flex-col items-center gap-2">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center {{ $index <= $currentIndex ? 'bg-indigo-600 text-white' : 'bg-white border-2 border-gray-300 text-gray-400' }} shadow-sm transition-colors duration-300">
                                        @if($index < $currentIndex)
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        @else
                                            <span class="text-sm font-bold">{{ $index + 1 }}</span>
                                        @endif
                                    </div>
                                    <span class="text-xs font-bold {{ $index <= $currentIndex ? 'text-gray-900' : 'text-gray-400' }} text-center w-20">{{ $label }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex justify-end">
                            @if(in_array($selectedOrder->status, ['pending', 'accepted', 'preparing', 'ready', 'served']))
                                @php
                                    $nextStatusMap = [
                                        'pending' => ['label' => 'Confirm Order', 'status' => 'accepted'],
                                        'accepted' => ['label' => 'Start Preparing', 'status' => 'preparing'],
                                        'preparing' => ['label' => 'Mark Ready', 'status' => 'ready'],
                                        'ready' => ['label' => 'Mark Served', 'status' => 'served'],
                                        'served' => ['label' => 'Complete Order', 'status' => 'completed'],
                                    ];
                                    $next = $nextStatusMap[$selectedOrder->status];
                                @endphp
                                <button wire:click="advanceOrderStatus" class="inline-flex items-center gap-2 px-6 py-3 bg-white border border-gray-300 rounded-lg text-sm font-bold text-gray-700 hover:bg-gray-50 hover:text-indigo-600 hover:border-indigo-300 transition-colors shadow-sm">
                                    {{ $next['label'] }}
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </button>
                            @endif
                        </div>
                    </div>

                    {{-- Order Items --}}
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Item Name</th>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Qty</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Price</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Amount</th>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Action</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($selectedOrder->items as $item)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-gray-900">{{ $item->item_name }}</div>
                                        @if($item->variant_id && $item->variant)
                                            <div class="text-xs text-indigo-600 font-semibold">└─ {{ $item->variant->name }}</div>
                                        @endif
                                        @if($item->addons)
                                            <div class="text-xs text-gray-500">+ {{ $item->formatted_addons }}</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="text-sm text-gray-900 font-bold bg-gray-100 rounded-md py-1 px-2 inline-block">{{ $item->quantity }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-500">
                                        ₹{{ number_format($item->unit_price, 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-bold text-gray-900">
                                        ₹{{ number_format($item->total_price, 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                        @if(!in_array($selectedOrder->status, ['completed', 'cancelled']))
                                            <button wire:click="deleteItem({{ $item->id }})" wire:confirm="Are you sure you want to remove this item?" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 p-2 rounded-lg transition-colors">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        
                        {{-- Order Summary --}}
                        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-medium text-gray-500">Item(s)</span>
                                <span class="text-sm font-bold text-gray-900">{{ $selectedOrder->items->sum('quantity') }}</span>
                            </div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-medium text-gray-500">Sub Total</span>
                                <span class="text-sm font-bold text-gray-900">₹{{ number_format($selectedOrder->subtotal, 2) }}</span>
                            </div>
                            @if($selectedOrder->tax > 0)
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-medium text-gray-500">Tax</span>
                                <span class="text-sm font-bold text-gray-900">₹{{ number_format($selectedOrder->tax, 2) }}</span>
                            </div>
                            @endif
                            <div class="flex justify-between items-center mb-4 mt-4 pt-4 border-t border-gray-200">
                                <span class="text-lg font-black text-gray-900">Total</span>
                                <span class="text-xl font-black text-orange-600">₹{{ number_format($selectedOrder->total, 2) }}</span>
                            </div>
                            @if($selectedOrder->payment)
                                <div class="flex justify-between items-center mt-2 p-3 bg-green-50 rounded-lg border border-green-100">
                                    <span class="text-sm font-bold text-green-800 flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        Paid via {{ strtoupper($selectedOrder->payment->method) }}
                                    </span>
                                    <span class="text-sm font-bold text-green-800">₹{{ number_format($selectedOrder->payment->amount, 2) }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Payment Processing --}}
                    @if(!$selectedOrder->payment && !in_array($selectedOrder->status, ['cancelled']))
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Payment</h3>
                        
                        {{-- Payment Methods --}}
                        <div class="grid grid-cols-3 gap-3 mb-6">
                            <button wire:click="setPaymentMethod('cash')" class="flex flex-col items-center justify-center p-3 rounded-xl border-2 transition-colors {{ $paymentMethod === 'cash' ? 'border-orange-500 bg-orange-50 text-orange-700' : 'border-gray-200 hover:border-orange-300 text-gray-600' }}">
                                <svg class="w-6 h-6 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                <span class="text-sm font-bold">Cash</span>
                            </button>
                            <button wire:click="setPaymentMethod('card')" class="flex flex-col items-center justify-center p-3 rounded-xl border-2 transition-colors {{ $paymentMethod === 'card' ? 'border-orange-500 bg-orange-50 text-orange-700' : 'border-gray-200 hover:border-orange-300 text-gray-600' }}">
                                <svg class="w-6 h-6 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                <span class="text-sm font-bold">Card</span>
                            </button>
                            <button wire:click="setPaymentMethod('upi')" class="flex flex-col items-center justify-center p-3 rounded-xl border-2 transition-colors {{ $paymentMethod === 'upi' ? 'border-orange-500 bg-orange-50 text-orange-700' : 'border-gray-200 hover:border-orange-300 text-gray-600' }}">
                                <svg class="w-6 h-6 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                                <span class="text-sm font-bold">UPI / QR</span>
                            </button>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Amount Paid (₹)</label>
                            <input type="number" step="0.01" wire:model.live="amountPaid" class="w-full px-4 py-3 text-lg font-bold bg-gray-50 border border-gray-300 rounded-xl focus:ring-orange-500 focus:border-orange-500" placeholder="0.00">
                            
                            @php
                                $due = $selectedOrder->total - $amountPaid;
                            @endphp
                            
                            <div class="flex justify-between items-center mt-3 text-sm font-bold">
                                @if($due > 0)
                                    <span class="text-red-500">Due Amount: ₹{{ number_format($due, 2) }}</span>
                                @elseif($due < 0)
                                    <span class="text-green-600">Balance to Return: ₹{{ number_format(abs($due), 2) }}</span>
                                @else
                                    <span class="text-green-600">Exact Amount</span>
                                @endif
                            </div>
                        </div>

                        <button wire:click="processPayment" class="w-full flex items-center justify-center gap-2 py-4 px-6 border border-transparent rounded-xl shadow-sm text-lg font-black text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            Add Payment
                        </button>
                    </div>
                    @endif

                </div>
                
                {{-- Footer Actions --}}
                <div class="bg-gray-100 px-6 py-4 border-t border-gray-200 flex gap-4 mt-auto">
                    <button class="flex-1 bg-white border border-gray-300 rounded-lg px-4 py-3 text-sm font-bold text-gray-700 hover:bg-gray-50 flex items-center justify-center gap-2 transition-colors" onclick="printBillFromModal()">
                        <svg class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        Print Bill
                    </button>
                    @if(!in_array($selectedOrder->status, ['completed', 'cancelled']))
                        <button wire:click="cancelOrder" wire:confirm="Are you sure you want to cancel this order?" class="flex-1 bg-red-600 border border-transparent rounded-lg px-4 py-3 text-sm font-bold text-white hover:bg-red-700 flex items-center justify-center gap-2 transition-colors">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            Cancel Order
                        </button>
                    @endif
                </div>

            </div>
            @endif
        </div>
    </div>

    {{-- Hidden Bill Print Template --}}
    @if($selectedOrder)
    <div style="display:none;" id="bill-print-template">
        <div style="width:280px; font-family:'Courier New', monospace; padding:10px; font-size:12px; color:#000; background:#fff; line-height: 1.4;">
            <div style="text-align:center; border-bottom:2px dashed #000; padding-bottom:8px; margin-bottom:8px;">
                <div style="font-size:18px; font-weight:bold; text-transform:uppercase;">{{ auth()->user()->currentRestaurant()->name }}</div>
                @if(auth()->user()->currentRestaurant()->address)
                    <div style="font-size:11px; margin-top:2px;">{{ auth()->user()->currentRestaurant()->address }}</div>
                @endif
                @if(auth()->user()->currentRestaurant()->phone)
                    <div style="font-size:11px;">Phone: {{ auth()->user()->currentRestaurant()->phone }}</div>
                @endif
                @if(auth()->user()->currentRestaurant()->gst_number)
                    <div style="font-size:11px;">GSTIN: {{ auth()->user()->currentRestaurant()->gst_number }}</div>
                @endif
                @if(auth()->user()->currentRestaurant()->food_license_number)
                    <div style="font-size:11px;">FSSAI: {{ auth()->user()->currentRestaurant()->food_license_number }}</div>
                @endif
                
                <div style="font-size:13px; font-weight:bold; margin: 8px 0 4px 0; border: 1px solid #000; padding: 3px; display: inline-block; letter-spacing: 1px;">RETAIL BILL</div>
                <div style="margin-top: 4px; font-weight: bold;">Order: #{{ $selectedOrder->order_number }}</div>
                @if($selectedOrder->kot_number)
                    <div style="font-weight: bold;">{{ $selectedOrder->kot_display_number }}</div>
                @endif
                <div>Date: {{ $selectedOrder->created_at->format('d/m/Y h:i A') }}</div>
                <div style="font-weight:bold; margin-top:4px; font-size: 13px;">
                    @if($selectedOrder->table)
                        🍽️ DINE IN - Table {{ $selectedOrder->table->table_number }}
                    @else
                        🛍️ TAKEAWAY
                    @endif
                </div>
                @if($selectedOrder->customer)
                    <div style="border-top:1px dotted #000; margin-top:6px; padding-top:4px; font-size:11px; text-align: left;">
                        <strong>Customer:</strong> {{ $selectedOrder->customer->name }}
                        @if($selectedOrder->customer->phone)<br><strong>Phone:</strong> {{ $selectedOrder->customer->phone }}@endif
                    </div>
                @endif
            </div>
            
            <table style="width:100%; border-collapse:collapse; font-size:12px;">
                <thead>
                    <tr style="border-bottom:1px dashed #000; font-weight:bold;">
                        <th style="text-align:left; padding:4px 0; width:55%;">Item</th>
                        <th style="text-align:center; padding:4px 0; width:15%;">Qty</th>
                        <th style="text-align:right; padding:4px 0; width:30%;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($selectedOrder->items as $item)
                        <tr style="border-bottom:1px dotted #ccc; vertical-align: top;">
                            <td style="padding:4px 0;">
                                {{ $item->item_name }}
                                @if($item->variant_id && $item->variant)
                                    <br><span style="font-size:10px; color:#555;">└─ {{ $item->variant->name }}</span>
                                @endif
                                @if($item->addons)
                                    <br><span style="font-size:10px; color:#555;">└─ Addons: {{ $item->formatted_addons }}</span>
                                @endif
                                @if($item->special_instructions)
                                    <br><span style="font-size:10px; color:#555; font-style:italic;">⚠ {{ $item->special_instructions }}</span>
                                @endif
                            </td>
                            <td style="text-align:center; padding:4px 0; font-weight:bold;">{{ $item->quantity }}</td>
                            <td style="text-align:right; padding:4px 0;">₹{{ number_format($item->total_price, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
            <div style="border-top:1px dashed #000; margin-top:8px; padding-top:6px; font-size:12px;">
                <div style="display:flex; justify-content:space-between; margin-bottom:2px;">
                    <span>Subtotal:</span>
                    <span>₹{{ number_format($selectedOrder->subtotal, 2) }}</span>
                </div>
                @if($selectedOrder->tax > 0)
                    <div style="display:flex; justify-content:space-between; margin-bottom:2px;">
                        <span>Tax:</span>
                        <span>₹{{ number_format($selectedOrder->tax, 2) }}</span>
                    </div>
                @endif
                @if($selectedOrder->service_charge > 0)
                    <div style="display:flex; justify-content:space-between; margin-bottom:2px;">
                        <span>Service Charge:</span>
                        <span>₹{{ number_format($selectedOrder->service_charge, 2) }}</span>
                    </div>
                @endif
                @if($selectedOrder->discount > 0)
                    <div style="display:flex; justify-content:space-between; margin-bottom:2px; color:#000;">
                        <span>Discount:</span>
                        <span>-₹{{ number_format($selectedOrder->discount, 2) }}</span>
                    </div>
                @endif
                <div style="display:flex; justify-content:space-between; font-weight:bold; font-size:14px; border-top:1px dashed #000; margin-top:6px; padding-top:6px;">
                    <span>Grand Total:</span>
                    <span>₹{{ number_format($selectedOrder->total, 2) }}</span>
                </div>
            </div>

            <div style="border-top:1px dashed #000; margin-top:8px; padding-top:6px; text-align:center;">
                @if($selectedOrder->payment)
                    <div style="font-weight:bold; font-size:12px; color:#000; border:1px solid #000; padding:2px 6px; display:inline-block; margin-bottom:4px;">
                        PAID via {{ strtoupper($selectedOrder->payment->method) }}
                    </div>
                    <div style="font-size:10px;">Paid: {{ $selectedOrder->payment->created_at?->format('d/m/Y h:i A') ?? $selectedOrder->updated_at->format('d/m/Y h:i A') }}</div>
                @else
                    <div style="font-weight:bold; font-size:12px; color:#000; border:1px dashed #000; padding:2px 6px; display:inline-block;">
                        UNPAID / DUE
                    </div>
                @endif
            </div>
            
            <div style="border-top:2px dashed #000; margin-top:10px; padding-top:8px; text-align:center; font-size:11px;">
                <div style="font-size:13px; font-weight:bold; margin-bottom:2px;">Thank You!</div>
                <div>Please Visit Again</div>
                <div style="font-size:9px; margin-top:8px; color:#666;">Software by {{ \App\Models\Setting::get('app_name', 'Restogic') }}</div>
            </div>
        </div>
    </div>
    @endif

    <script>
    function printBillFromModal() {
        const content = document.getElementById('bill-print-template');
        if (!content) return;
        const innerHTML = content.innerHTML;
        const win = window.open('', '_blank', 'width=320,height=600');
        win.document.write('<html><head><title>Print Bill</title><style>body{margin:0;padding:0;font-family:"Courier New",monospace;}</style></head><body>');
        win.document.write(innerHTML);
        win.document.write('</body></html>');
        win.document.close();
        win.focus();
        setTimeout(() => { win.print(); win.close(); }, 300);
    }
    </script>
</div>
</div>
