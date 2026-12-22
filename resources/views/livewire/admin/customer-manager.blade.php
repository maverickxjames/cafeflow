<div>
    @section('page-title', 'Customers')

    <!-- Controls Row -->
    <div class="flex flex-col md:flex-row gap-4 justify-between items-center bg-[#0e1322] border border-gray-800 rounded-2xl p-4 mb-6 shadow-lg">
        <!-- Search -->
        <div class="relative w-full md:w-80">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </span>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search customer, phone, email..." class="pl-10 w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white placeholder-gray-500 focus:border-indigo-500">
        </div>

        <!-- Filter controls -->
        <div class="flex items-center gap-3 w-full md:w-auto justify-end">
            <span class="text-xs text-gray-400 font-semibold uppercase">Restaurant:</span>
            <select wire:model.live="restaurantFilter" class="bg-gray-900 border-gray-800 rounded-xl text-xs text-white py-2 px-3 focus:border-indigo-500">
                <option value="all">All Restaurants</option>
                @foreach($restaurants as $res)
                    <option value="{{ $res->id }}">{{ $res->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-[#0e1322] border border-gray-800 rounded-2xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-800">
                <thead>
                    <tr class="bg-gray-900/50">
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Customer Info</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Restaurant</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Visits</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider font-semibold text-gray-400">Total Spent</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Loyalty Points</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Segment</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider pr-6">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800/60">
                    @forelse($customers as $customer)
                        <tr class="hover:bg-white/[0.01] transition-all">
                            <!-- Customer Info -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="h-9 w-9 rounded-full bg-gradient-to-tr from-indigo-500/10 to-purple-500/10 border border-gray-800 flex items-center justify-center font-bold text-indigo-400 text-xs">
                                        {{ substr($customer->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-white">{{ $customer->name }}</div>
                                        <div class="text-xs text-gray-400">{{ $customer->email ?: 'No Email' }} | {{ $customer->phone ?: 'No Phone' }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- Restaurant -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                {{ $customer->restaurant->name }}
                            </td>

                            <!-- Visits -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                {{ $customer->visit_count }}
                            </td>

                            <!-- Total Spent -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-emerald-400">
                                ₹{{ number_format($customer->total_spent, 2) }}
                            </td>

                            <!-- Loyalty Points -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-400 font-bold">
                                {{ $customer->loyalty_points }} pts
                            </td>

                            <!-- Segment -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 inline-flex text-[10px] leading-5 font-semibold rounded-full border 
                                    @if($customer->segment === 'vip') bg-amber-500/10 text-amber-400 border-amber-500/20 
                                    @elseif($customer->segment === 'regular') bg-indigo-500/10 text-indigo-400 border-indigo-500/20 
                                    @elseif($customer->segment === 'returning') bg-emerald-500/10 text-emerald-400 border-emerald-500/20 
                                    @else bg-gray-500/10 text-gray-400 border-gray-500/20 @endif">
                                    {{ ucfirst($customer->segment) }}
                                </span>
                            </td>

                            <!-- Details -->
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button wire:click="openDetail({{ $customer->id }})" class="p-2 rounded-lg bg-gray-800 text-gray-300 hover:text-white transition">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-sm text-gray-500">No customers registered in database.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-6 border-t border-gray-800">
            {{ $customers->links() }}
        </div>
    </div>

    <!-- Customer Detail Modal -->
    <div x-data="{ open: @entangle('showDetailModal') }" x-show="open" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto px-4" style="display: none;">
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="open = false"></div>
        
        <div class="bg-[#0e1424] border border-gray-800 rounded-2xl w-full max-w-lg overflow-hidden shadow-2xl relative z-10" x-show="open" x-transition>
            <div class="px-6 py-4 border-b border-gray-800 flex items-center justify-between bg-gray-900/50">
                <h3 class="text-base font-semibold text-white">Customer History Profile</h3>
                <button @click="open = false" class="text-gray-400 hover:text-white">✕</button>
            </div>

            @if($selectedCustomer)
                <div class="p-6 space-y-5 max-h-[60vh] overflow-y-auto">
                    <!-- Profile header -->
                    <div class="flex items-center gap-3">
                        <div class="h-12 w-12 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-600 flex items-center justify-center font-bold text-white text-lg">
                            {{ substr($selectedCustomer->name, 0, 1) }}
                        </div>
                        <div>
                            <h4 class="text-base font-semibold text-white">{{ $selectedCustomer->name }}</h4>
                            <p class="text-xs text-gray-400">First Visit: {{ $selectedCustomer->first_visit_at ? $selectedCustomer->first_visit_at->format('M d, Y') : 'N/A' }}</p>
                        </div>
                    </div>

                    <!-- Metrics cards -->
                    <div class="grid grid-cols-3 gap-3 text-center">
                        <div class="bg-gray-900 p-3 rounded-xl border border-gray-850">
                            <span class="text-[10px] text-gray-500 uppercase tracking-widest block mb-1">Orders</span>
                            <span class="text-base font-bold text-white">{{ $selectedCustomer->total_orders }}</span>
                        </div>
                        <div class="bg-gray-900 p-3 rounded-xl border border-gray-850">
                            <span class="text-[10px] text-gray-500 uppercase tracking-widest block mb-1">Total Spent</span>
                            <span class="text-base font-bold text-emerald-400">₹{{ number_format($selectedCustomer->total_spent, 0) }}</span>
                        </div>
                        <div class="bg-gray-900 p-3 rounded-xl border border-gray-850">
                            <span class="text-[10px] text-gray-500 uppercase tracking-widest block mb-1">Loyalty</span>
                            <span class="text-base font-bold text-indigo-400">{{ $selectedCustomer->loyalty_points }} pts</span>
                        </div>
                    </div>

                    <!-- Order History Log -->
                    <div class="space-y-2 pt-2 border-t border-gray-800">
                        <span class="text-xs font-bold text-indigo-400 uppercase tracking-widest block">Linked Orders History</span>
                        <div class="divide-y divide-gray-800 border border-gray-850 rounded-xl bg-gray-900/40 p-3 max-h-40 overflow-y-auto space-y-1">
                            @forelse($selectedCustomer->orders as $order)
                                <div class="flex justify-between items-center py-2 text-xs">
                                    <div>
                                        <span class="text-white font-mono font-semibold">{{ $order->order_number }}</span>
                                        <span class="text-gray-500 block">Table: {{ $order->table->number ?? 'N/A' }} | {{ $order->created_at->format('M d, Y H:i') }}</span>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-white font-bold block">₹{{ number_format($order->total, 2) }}</span>
                                        <span class="text-[10px] text-emerald-400">{{ ucfirst($order->status) }}</span>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-xs text-gray-500 py-4">No order history found for this customer.</div>
                            @endforelse
                        </div>
                    </div>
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
