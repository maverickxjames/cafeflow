<div>
    @section('page-title', 'System Orders')

    <!-- Controls Row -->
    <div class="flex flex-col md:flex-row gap-4 justify-between items-center bg-[#0e1322] border border-gray-800 rounded-2xl p-4 mb-6 shadow-lg">
        <!-- Search -->
        <div class="relative w-full md:w-80">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </span>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search order #, restaurant, customer..." class="pl-10 w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white placeholder-gray-500 focus:border-indigo-500">
        </div>

        <!-- Filter controls -->
        <div class="flex flex-wrap items-center gap-4 w-full md:w-auto justify-end">
            <!-- Restaurant Filter -->
            <div class="flex items-center gap-2">
                <span class="text-xs text-gray-400 font-semibold uppercase">Restaurant:</span>
                <select wire:model.live="restaurantFilter" class="bg-gray-900 border-gray-800 rounded-xl text-xs text-white py-2 px-3 focus:border-indigo-500">
                    <option value="all">All Restaurants</option>
                    @foreach($restaurants as $res)
                        <option value="{{ $res->id }}">{{ $res->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Status Filter -->
            <div class="flex items-center gap-2">
                <span class="text-xs text-gray-400 font-semibold uppercase">Status:</span>
                <select wire:model.live="statusFilter" class="bg-gray-900 border-gray-800 rounded-xl text-xs text-white py-2 px-3 focus:border-indigo-500">
                    <option value="all">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="accepted">Accepted</option>
                    <option value="preparing">Preparing</option>
                    <option value="ready">Ready</option>
                    <option value="served">Served</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-[#0e1322] border border-gray-800 rounded-2xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-800">
                <thead>
                    <tr class="bg-gray-900/50">
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Order No</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Restaurant</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Table / Customer</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Value</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider font-medium text-gray-400">Date/Time</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider pr-6">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800/60">
                    @forelse($orders as $order)
                        <tr class="hover:bg-white/[0.01] transition-all">
                            <!-- Order number -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-white font-mono">
                                {{ $order->order_number }}
                            </td>

                            <!-- Restaurant -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                {{ $order->restaurant->name }}
                            </td>

                            <!-- Table / Customer -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-white">Table: {{ $order->table->number ?? 'N/A' }}</div>
                                <div class="text-xs text-gray-500">{{ $order->customer->name ?? 'Walk-in Guest' }}</div>
                            </td>

                            <!-- Total -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-indigo-400">
                                ₹{{ number_format($order->total, 2) }}
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 inline-flex text-[10px] leading-5 font-semibold rounded-full border 
                                    @if($order->status === 'completed') bg-emerald-500/10 text-emerald-400 border-emerald-500/20 
                                    @elseif($order->status === 'cancelled') bg-rose-500/10 text-rose-400 border-rose-500/20 
                                    @elseif(in_array($order->status, ['preparing', 'ready'])) bg-indigo-500/10 text-indigo-400 border-indigo-500/20 
                                    @else bg-amber-500/10 text-amber-400 border-amber-500/20 @endif">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>

                            <!-- Created Date -->
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-400">
                                {{ $order->created_at->format('M d, Y H:i') }}
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button wire:click="openDetail({{ $order->id }})" class="px-3 py-1.5 rounded-lg bg-gray-800 hover:bg-gray-700 text-xs font-semibold text-white transition">
                                    View Receipt
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-sm text-gray-500">No orders found matching parameters.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-6 border-t border-gray-800">
            {{ $orders->links() }}
        </div>
    </div>

    <!-- Order Detail modal -->
    <div x-data="{ open: @entangle('showDetailModal') }" x-show="open" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto px-4" style="display: none;">
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="open = false"></div>
        
        <div class="bg-[#0e1424] border border-gray-800 rounded-2xl w-full max-w-lg overflow-hidden shadow-2xl relative z-10" x-show="open" x-transition>
            <div class="px-6 py-4 border-b border-gray-800 flex items-center justify-between bg-gray-900/50">
                <div>
                    <h3 class="text-base font-semibold text-white">Order Invoice Summary</h3>
                    @if($selectedOrder)
                        <span class="text-xs font-mono text-gray-500">{{ $selectedOrder->order_number }}</span>
                    @endif
                </div>
                <button @click="open = false" class="text-gray-400 hover:text-white">✕</button>
            </div>

            @if($selectedOrder)
                <div class="p-6 space-y-5 max-h-[60vh] overflow-y-auto">
                    <!-- Restaurant & Table Header -->
                    <div class="flex justify-between border-b border-gray-800 pb-3">
                        <div>
                            <span class="text-[10px] text-gray-500 uppercase font-bold tracking-wider block">Restaurant</span>
                            <span class="text-sm text-white font-semibold">{{ $selectedOrder->restaurant->name }}</span>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] text-gray-500 uppercase font-bold tracking-wider block">Table & Server</span>
                            <span class="text-sm text-white font-semibold">Table #{{ $selectedOrder->table->number ?? 'N/A' }}</span>
                            <span class="block text-[10px] text-gray-400">{{ $selectedOrder->waiter->name ?? 'Digital QR Self' }}</span>
                        </div>
                    </div>

                    <!-- Items List -->
                    <div class="space-y-3">
                        <span class="text-xs font-bold text-indigo-400 uppercase tracking-widest block">Ordered Items</span>
                        <div class="divide-y divide-gray-800/60 bg-gray-900/40 rounded-xl border border-gray-800 p-3">
                            @foreach($selectedOrder->items as $item)
                                <div class="flex justify-between items-center py-2 text-xs">
                                    <div>
                                        <span class="text-white font-medium">{{ $item->menuItem->name ?? 'Unknown item' }}</span>
                                        <span class="text-gray-500 block">Qty: {{ $item->quantity }} × ₹{{ number_format($item->price, 2) }}</span>
                                    </div>
                                    <span class="text-white font-semibold">₹{{ number_format($item->total, 2) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Billing Calculations -->
                    <div class="space-y-2 pt-2 border-t border-gray-800">
                        <div class="flex justify-between text-xs text-gray-400">
                            <span>Subtotal</span>
                            <span>₹{{ number_format($selectedOrder->subtotal, 2) }}</span>
                        </div>
                        @if($selectedOrder->discount > 0)
                            <div class="flex justify-between text-xs text-rose-400">
                                <span>Discount</span>
                                <span>-₹{{ number_format($selectedOrder->discount, 2) }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between text-xs text-gray-400">
                            <span>GST / Tax</span>
                            <span>₹{{ number_format($selectedOrder->tax, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-xs text-gray-400">
                            <span>Service Charge</span>
                            <span>₹{{ number_format($selectedOrder->service_charge, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm text-white font-bold pt-2 border-t border-gray-850">
                            <span>Grand Total</span>
                            <span class="text-indigo-400">₹{{ number_format($selectedOrder->total, 2) }}</span>
                        </div>
                    </div>

                    <!-- Special instructions / Cancellation comments -->
                    @if($selectedOrder->special_instructions)
                        <div class="p-3 bg-gray-900 border border-gray-850 rounded-xl text-xs">
                            <span class="font-bold text-gray-300 block mb-1">Kitchen Instructions:</span>
                            <p class="text-gray-400">{{ $selectedOrder->special_instructions }}</p>
                        </div>
                    @endif

                    @if($selectedOrder->status === 'cancelled' && $selectedOrder->cancellation_reason)
                        <div class="p-3 bg-rose-500/10 border border-rose-500/20 text-rose-400 rounded-xl text-xs">
                            <span class="font-bold block mb-1">Cancellation Reason:</span>
                            <p>{{ $selectedOrder->cancellation_reason }}</p>
                        </div>
                    @endif
                </div>

                <div class="px-6 py-4 border-t border-gray-800 bg-gray-900/50 flex justify-end">
                    <button @click="open = false" class="px-4 py-2 text-sm font-semibold rounded-xl bg-gray-800 text-gray-300 hover:bg-gray-700 transition">
                        Close
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>
