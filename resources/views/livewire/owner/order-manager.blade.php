<div wire:poll.10s>
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Live Orders</h1>
            <p class="mt-1 text-sm text-gray-500">Track and manage active orders in real-time.</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center gap-x-1.5 rounded-full px-3 py-1.5 text-sm font-medium text-gray-900 bg-white ring-1 ring-inset ring-gray-200">
                <svg class="h-1.5 w-1.5 fill-green-500" viewBox="0 0 6 6" aria-hidden="true">
                    <circle cx="3" cy="3" r="3" />
                </svg>
                Live updating
            </span>
            <a href="{{ route('owner.orders.counter') }}" class="inline-flex items-center justify-center gap-x-2 rounded-xl bg-orange-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-orange-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-600 transition">
                <svg class="-ml-0.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                </svg>
                New Counter Order
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @forelse($activeOrders as $order)
            <div class="bg-white overflow-hidden shadow-sm border border-gray-200 rounded-xl flex flex-col">
                <div class="p-5 border-b border-gray-100 flex justify-between items-start">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">{{ $order->order_number }}</h3>
                        <p class="text-sm font-medium text-gray-500 mt-1">
                            {{ $order->table ? 'Table ' . $order->table->table_number : 'Takeaway' }}
                        </p>
                    </div>
                    <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                        {{ $order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                        {{ $order->status === 'accepted' ? 'bg-blue-100 text-blue-800' : '' }}
                        {{ $order->status === 'preparing' ? 'bg-indigo-100 text-indigo-800' : '' }}
                        {{ $order->status === 'ready' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $order->status === 'served' ? 'bg-gray-100 text-gray-800' : '' }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
                
                <div class="px-5 py-4 bg-gray-50 flex-1">
                    <div class="text-sm text-gray-900 font-medium mb-2">Order Items (Total: ₹{{ number_format($order->total, 2) }})</div>
                    <ul class="space-y-2">
                        {{-- Here we would loop through order items if eager loaded, for now just placeholder text or fetch items --}}
                        <li class="text-sm text-gray-600">Items hidden for brevity (Kanban view)</li>
                    </ul>
                    <div class="mt-4 text-xs text-gray-500 flex items-center">
                        <svg class="mr-1.5 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Ordered {{ $order->created_at->diffForHumans() }}
                    </div>
                </div>

                <div class="px-5 py-3 border-t border-gray-100 bg-white">
                    <div class="flex gap-2">
                        <button wire:click="$dispatch('open-order-details', { orderId: {{ $order->id }} })" class="flex-1 bg-gray-100 text-gray-700 hover:bg-gray-200 px-3 py-2 text-sm font-medium rounded-lg text-center transition">
                            View Details
                        </button>
                        @if($order->status === 'pending')
                            <button wire:click="updateStatus({{ $order->id }}, 'accepted')" class="flex-1 bg-blue-50 text-blue-700 hover:bg-blue-100 px-3 py-2 text-sm font-medium rounded-lg text-center transition">Accept</button>
                        @elseif($order->status === 'accepted')
                            <button wire:click="updateStatus({{ $order->id }}, 'preparing')" class="flex-1 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 px-3 py-2 text-sm font-medium rounded-lg text-center transition">Start Prep</button>
                        @elseif($order->status === 'preparing')
                            <button wire:click="updateStatus({{ $order->id }}, 'ready')" class="flex-1 bg-green-50 text-green-700 hover:bg-green-100 px-3 py-2 text-sm font-medium rounded-lg text-center transition">Mark Ready</button>
                        @elseif($order->status === 'ready')
                            <button wire:click="updateStatus({{ $order->id }}, 'served')" class="flex-1 bg-orange-50 text-orange-700 hover:bg-orange-100 px-3 py-2 text-sm font-medium rounded-lg text-center transition">Mark Served</button>
                        @elseif($order->status === 'served')
                            <button wire:click="updateStatus({{ $order->id }}, 'completed')" class="flex-1 bg-gray-900 text-white hover:bg-gray-800 px-3 py-2 text-sm font-medium rounded-lg text-center transition">Complete</button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No active orders</h3>
                <p class="mt-1 text-sm text-gray-500">New orders will appear here automatically.</p>
            </div>
        @endforelse
    </div>
</div>
