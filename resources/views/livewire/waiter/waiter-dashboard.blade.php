<div>
    {{-- Page Header --}}
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900">Welcome, {{ auth()->user()->name }} 👋</h1>
                <p class="mt-1 text-sm text-gray-500">Today's overview — {{ now()->format('l, M d, Y') }}</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-bold bg-blue-100 text-blue-800 border border-blue-200">
                    <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Waiter
                </span>
            </div>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">My Orders</p>
                    <p class="text-3xl font-extrabold text-gray-900 mt-1">{{ $myOrders }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Active Orders</p>
                    <p class="text-3xl font-extrabold text-orange-600 mt-1">{{ $activeOrders }}</p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Completed</p>
                    <p class="text-3xl font-extrabold text-green-600 mt-1">{{ $completedOrders }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">My Revenue</p>
                    <p class="text-3xl font-extrabold text-indigo-600 mt-1">₹{{ number_format($totalRevenue, 0) }}</p>
                </div>
                <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="flex items-center gap-3">
                <button wire:click="$set('statusFilter', 'active')" class="px-4 py-2 rounded-lg text-sm font-bold transition-colors {{ $statusFilter === 'active' ? 'bg-orange-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    🔥 Active Orders
                </button>
                <button wire:click="$set('statusFilter', 'my')" class="px-4 py-2 rounded-lg text-sm font-bold transition-colors {{ $statusFilter === 'my' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    👤 My Orders
                </button>
                <button wire:click="$set('statusFilter', 'unassigned')" class="px-4 py-2 rounded-lg text-sm font-bold transition-colors {{ $statusFilter === 'unassigned' ? 'bg-purple-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    🆕 Unassigned
                </button>
                <button wire:click="$set('statusFilter', 'all')" class="px-4 py-2 rounded-lg text-sm font-bold transition-colors {{ $statusFilter === 'all' ? 'bg-gray-800 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    All Today
                </button>
            </div>
            <div class="text-sm text-gray-500">
                <span class="font-bold text-gray-900">{{ $orders->count() }}</span> orders shown
            </div>
        </div>
    </div>

    {{-- Orders Grid --}}
    @if($orders->isEmpty())
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-16 text-center">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            <h3 class="text-lg font-bold text-gray-500">No orders found</h3>
            <p class="text-sm text-gray-400 mt-1">
                @if($statusFilter === 'unassigned')
                    All orders are currently assigned. Great work! 🎉
                @elseif($statusFilter === 'my')
                    You haven't claimed any orders yet today.
                @else
                    No active orders right now. Check back soon.
                @endif
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" wire:poll.15s>
            @foreach($orders as $order)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
                    {{-- Card Header --}}
                    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="text-lg font-extrabold text-gray-900">#{{ $order->order_number }}</span>
                            @if($order->table)
                                <span class="text-xs font-bold bg-gray-100 text-gray-600 px-2 py-1 rounded-lg">Table {{ $order->table->table_number }}</span>
                            @else
                                <span class="text-xs font-bold bg-orange-100 text-orange-600 px-2 py-1 rounded-lg">Takeaway</span>
                            @endif
                        </div>
                        @php
                            $statusColors = [
                                'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                'accepted' => 'bg-blue-100 text-blue-800 border-blue-200',
                                'preparing' => 'bg-purple-100 text-purple-800 border-purple-200',
                                'ready' => 'bg-green-100 text-green-800 border-green-200',
                                'served' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                'completed' => 'bg-gray-100 text-gray-600 border-gray-200',
                                'cancelled' => 'bg-red-100 text-red-800 border-red-200',
                            ];
                        @endphp
                        <span class="px-3 py-1 text-xs font-bold rounded-full border {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-600' }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>

                    {{-- Card Body --}}
                    <div class="px-5 py-4 space-y-3">
                        {{-- Customer --}}
                        <div class="flex items-center gap-2 text-sm">
                            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            <span class="text-gray-600 font-medium">{{ $order->customer->name ?? 'Guest' }}</span>
                        </div>

                        {{-- Items Preview --}}
                        <div class="text-sm text-gray-500">
                            @foreach($order->items->take(3) as $item)
                                <div class="flex justify-between">
                                    <span>{{ $item->quantity }}× {{ $item->item_name }}</span>
                                    <span class="text-gray-400">₹{{ number_format($item->total_price, 0) }}</span>
                                </div>
                            @endforeach
                            @if($order->items->count() > 3)
                                <span class="text-xs text-gray-400">+{{ $order->items->count() - 3 }} more items</span>
                            @endif
                        </div>

                        {{-- Total & Time --}}
                        <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                            <span class="text-lg font-black text-gray-900">₹{{ number_format($order->total, 0) }}</span>
                            <span class="text-xs text-gray-400">{{ $order->created_at->diffForHumans() }}</span>
                        </div>

                        {{-- Waiter Assignment --}}
                        <div class="flex items-center gap-2 text-xs">
                            @if($order->waiter_id === auth()->id())
                                <span class="inline-flex items-center px-2 py-1 bg-blue-50 text-blue-700 rounded-md font-bold border border-blue-200">
                                    <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    Assigned to you
                                </span>
                            @elseif($order->waiter)
                                <span class="inline-flex items-center px-2 py-1 bg-gray-50 text-gray-500 rounded-md font-medium">
                                    👤 {{ $order->waiter->name }}
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-1 bg-yellow-50 text-yellow-700 rounded-md font-bold border border-yellow-200">
                                    ⚠️ Unassigned
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Card Actions --}}
                    <div class="px-5 py-3 bg-gray-50 border-t border-gray-100 flex items-center gap-2">
                        @if(!$order->waiter_id)
                            <button wire:click="claimOrder({{ $order->id }})" class="flex-1 bg-blue-600 text-white text-sm font-bold py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors flex items-center justify-center gap-1">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                Claim Order
                            </button>
                        @endif
                        @if(in_array($order->status, ['pending', 'accepted', 'preparing', 'ready']))
                            @php
                                $nextLabels = [
                                    'pending' => 'Confirm',
                                    'accepted' => 'Start Prep',
                                    'preparing' => 'Mark Ready',
                                    'ready' => 'Serve',
                                ];
                            @endphp
                            <button wire:click="advanceStatus({{ $order->id }})" class="flex-1 bg-orange-600 text-white text-sm font-bold py-2 px-4 rounded-lg hover:bg-orange-700 transition-colors flex items-center justify-center gap-1">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                {{ $nextLabels[$order->status] ?? 'Advance' }}
                            </button>
                        @endif
                        <button wire:click="$dispatch('open-order-details', { orderId: {{ $order->id }} })" class="bg-white border border-gray-300 text-gray-700 text-sm font-bold py-2 px-3 rounded-lg hover:bg-gray-50 transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
