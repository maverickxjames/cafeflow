<div>
    @section('page-title', 'Payments')

    <!-- Controls Row -->
    <div class="flex flex-col md:flex-row gap-4 justify-between items-center bg-[#0e1322] border border-gray-800 rounded-2xl p-4 mb-6 shadow-lg">
        <!-- Search -->
        <div class="relative w-full md:w-80">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </span>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search payment ID, order #, customer..." class="pl-10 w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white placeholder-gray-500 focus:border-indigo-500">
        </div>

        <!-- Filter controls -->
        <div class="flex flex-wrap items-center gap-3 w-full md:w-auto justify-end">
            <!-- Restaurant Filter -->
            <select wire:model.live="restaurantFilter" class="bg-gray-900 border-gray-800 rounded-xl text-xs text-white py-2 px-3 focus:border-indigo-500">
                <option value="all">All Restaurants</option>
                @foreach($restaurants as $res)
                    <option value="{{ $res->id }}">{{ $res->name }}</option>
                @endforeach
            </select>

            <!-- Method Filter -->
            <select wire:model.live="methodFilter" class="bg-gray-900 border-gray-800 rounded-xl text-xs text-white py-2 px-3 focus:border-indigo-500">
                <option value="all">All Methods</option>
                <option value="cash">Cash</option>
                <option value="card">Card</option>
                <option value="razorpay">Razorpay</option>
                <option value="upi">UPI</option>
            </select>

            <!-- Status Filter -->
            <select wire:model.live="statusFilter" class="bg-gray-900 border-gray-800 rounded-xl text-xs text-white py-2 px-3 focus:border-indigo-500">
                <option value="all">All Statuses</option>
                <option value="completed">Completed / Paid</option>
                <option value="paid">Paid</option>
                <option value="pending">Pending</option>
                <option value="failed">Failed</option>
                <option value="refunded">Refunded</option>
            </select>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-[#0e1322] border border-gray-800 rounded-2xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-800">
                <thead>
                    <tr class="bg-gray-900/50">
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Transaction ID</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Restaurant</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Linked Order</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Amount</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Method</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Date / Time</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider pr-6">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800/60">
                    @forelse($payments as $payment)
                        <tr class="hover:bg-white/[0.01] transition-all">
                            <!-- Transaction ID -->
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-white font-mono">
                                {{ $payment->razorpay_payment_id ?: 'CASH-' . str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}
                            </td>

                            <!-- Restaurant -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                {{ $payment->restaurant->name }}
                            </td>

                            <!-- Linked Order -->
                            <td class="px-6 py-4 whitespace-nowrap text-xs font-mono text-gray-400">
                                {{ $payment->order->order_number ?? 'N/A' }}
                            </td>

                            <!-- Amount -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-emerald-400">
                                ₹{{ number_format($payment->amount, 2) }}
                            </td>

                            <!-- Method -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded bg-gray-800 text-gray-300 text-xs font-medium uppercase border border-gray-700">
                                    {{ $payment->method }}
                                </span>
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 inline-flex text-[10px] leading-5 font-semibold rounded-full border 
                                    @if(in_array($payment->status, ['completed', 'paid'])) bg-emerald-500/10 text-emerald-400 border-emerald-500/20 
                                    @elseif($payment->status === 'refunded') bg-indigo-500/10 text-indigo-400 border-indigo-500/20 
                                    @elseif($payment->status === 'failed') bg-rose-500/10 text-rose-400 border-rose-500/20 
                                    @else bg-amber-500/10 text-amber-400 border-amber-500/20 @endif">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </td>

                            <!-- Date -->
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-400">
                                {{ $payment->created_at->format('M d, Y H:i') }}
                            </td>

                            <!-- Details -->
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button wire:click="openDetail({{ $payment->id }})" class="p-2 rounded-lg bg-gray-800 text-gray-300 hover:text-white transition">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-sm text-gray-500">No transactions recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-6 border-t border-gray-800">
            {{ $payments->links() }}
        </div>
    </div>

    <!-- Transaction Detail Modal -->
    <div x-data="{ open: @entangle('showDetailModal') }" x-show="open" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto px-4" style="display: none;">
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="open = false"></div>
        
        <div class="bg-[#0e1424] border border-gray-800 rounded-2xl w-full max-w-lg overflow-hidden shadow-2xl relative z-10" x-show="open" x-transition>
            <div class="px-6 py-4 border-b border-gray-800 flex items-center justify-between bg-gray-900/50">
                <h3 class="text-base font-semibold text-white">Payment Details</h3>
                <button @click="open = false" class="text-gray-400 hover:text-white">✕</button>
            </div>

            @if($selectedPayment)
                <div class="p-6 space-y-4 max-h-[65vh] overflow-y-auto">
                    <!-- Amount and status badge -->
                    <div class="flex items-center justify-between bg-gray-900/50 p-4 border border-gray-850 rounded-2xl">
                        <div>
                            <span class="text-[10px] text-gray-500 uppercase font-bold tracking-wider block">Transaction Amount</span>
                            <span class="text-2xl font-extrabold text-white">₹{{ number_format($selectedPayment->amount, 2) }}</span>
                        </div>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full border 
                            @if(in_array($selectedPayment->status, ['completed', 'paid'])) bg-emerald-500/10 text-emerald-400 border-emerald-500/20 
                            @elseif($selectedPayment->status === 'refunded') bg-indigo-500/10 text-indigo-400 border-indigo-500/20 
                            @else bg-rose-500/10 text-rose-400 border-rose-500/20 @endif">
                            {{ ucfirst($selectedPayment->status) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-4 text-xs">
                        <!-- Restaurant -->
                        <div class="p-3 bg-[#0d1222] border border-gray-850 rounded-xl">
                            <span class="text-gray-500 block mb-1">Restaurant</span>
                            <span class="text-white font-semibold block">{{ $selectedPayment->restaurant->name }}</span>
                        </div>
                        <!-- Method -->
                        <div class="p-3 bg-[#0d1222] border border-gray-850 rounded-xl">
                            <span class="text-gray-500 block mb-1">Method / Source</span>
                            <span class="text-white font-semibold uppercase block">{{ $selectedPayment->method }}</span>
                        </div>

                        <!-- Razorpay Payment ID -->
                        <div class="p-3 bg-[#0d1222] border border-gray-850 rounded-xl col-span-2">
                            <span class="text-gray-500 block mb-1">Razorpay Payment ID</span>
                            <span class="text-white font-mono block select-all">{{ $selectedPayment->razorpay_payment_id ?: 'N/A' }}</span>
                        </div>

                        <!-- Razorpay Order ID -->
                        <div class="p-3 bg-[#0d1222] border border-gray-850 rounded-xl col-span-2">
                            <span class="text-gray-500 block mb-1">Razorpay Order ID</span>
                            <span class="text-white font-mono block select-all">{{ $selectedPayment->razorpay_order_id ?: 'N/A' }}</span>
                        </div>

                        <!-- Paid At -->
                        <div class="p-3 bg-[#0d1222] border border-gray-850 rounded-xl">
                            <span class="text-gray-500 block mb-1">Paid At</span>
                            <span class="text-white block">{{ $selectedPayment->paid_at ? $selectedPayment->paid_at->format('M d, Y H:i:s') : 'N/A' }}</span>
                        </div>
                        <!-- Refunded At -->
                        <div class="p-3 bg-[#0d1222] border border-gray-850 rounded-xl">
                            <span class="text-gray-500 block mb-1">Refunded At</span>
                            <span class="text-white block">{{ $selectedPayment->refunded_at ? $selectedPayment->refunded_at->format('M d, Y H:i:s') : 'N/A' }}</span>
                        </div>
                    </div>

                    <!-- Linked Order & Customer -->
                    <div class="border-t border-gray-800 pt-4 space-y-2">
                        <span class="text-xs font-semibold text-indigo-400 uppercase tracking-widest block">Associated Details</span>
                        <div class="p-3 bg-gray-900 border border-gray-850 rounded-xl flex justify-between items-center text-xs">
                            <div>
                                <span class="text-white font-semibold">Order: {{ $selectedPayment->order->order_number ?? 'N/A' }}</span>
                                <span class="text-gray-500 block">{{ $selectedPayment->customer->name ?? 'Walk-in Guest' }}</span>
                            </div>
                            @if($selectedPayment->order)
                                <a href="{{ route('admin.orders') }}?search={{ $selectedPayment->order->order_number }}" class="text-indigo-400 font-semibold hover:text-indigo-300">
                                    View Order Details →
                                </a>
                            @endif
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
