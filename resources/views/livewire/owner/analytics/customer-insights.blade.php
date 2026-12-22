<div class="space-y-6 pb-12">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Customer Insights</h1>
            <p class="text-gray-500 mt-1">Understand your audience and drive loyalty.</p>
        </div>
        <select wire:model.live="period" class="rounded-xl border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm focus:border-orange-500 focus:ring-orange-500">
            <option value="today">Today</option>
            <option value="yesterday">Yesterday</option>
            <option value="7">Last 7 Days</option>
            <option value="30">Last 30 Days</option>
            <option value="90">Last 90 Days</option>
        </select>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-3">
                <div class="bg-blue-50 p-2.5 rounded-xl">
                    <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase">Total Customers</p>
                    <p class="text-2xl font-black text-gray-900">{{ number_format($totalCustomers) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-3">
                <div class="bg-green-50 p-2.5 rounded-xl">
                    <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase">New Customers</p>
                    <p class="text-2xl font-black text-gray-900">{{ number_format($newCustomers) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-3">
                <div class="bg-purple-50 p-2.5 rounded-xl">
                    <svg class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase">Repeat Rate</p>
                    <p class="text-2xl font-black text-gray-900">{{ $repeatRate }}%</p>
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-3">
                <div class="bg-orange-50 p-2.5 rounded-xl">
                    <svg class="w-5 h-5 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase">Avg. Spending</p>
                    <p class="text-2xl font-black text-gray-900">₹{{ number_format($avgSpending, 0) }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Segment Breakdown -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900 mb-6">Customer Segments</h3>
            <div class="space-y-4">
                @php
                    $segmentData = [
                        ['label' => 'VIP', 'count' => $segments->vip ?? 0, 'color' => 'orange', 'icon' => '⭐'],
                        ['label' => 'Regular', 'count' => $segments->regular ?? 0, 'color' => 'blue', 'icon' => '🔁'],
                        ['label' => 'Returning', 'count' => $segments->returning_c ?? 0, 'color' => 'green', 'icon' => '👋'],
                        ['label' => 'New', 'count' => $segments->new_c ?? 0, 'color' => 'gray', 'icon' => '🆕'],
                    ];
                    $segmentTotal = max(array_sum(array_column($segmentData, 'count')), 1);
                @endphp
                @foreach($segmentData as $seg)
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-sm font-semibold text-gray-700">{{ $seg['icon'] }} {{ $seg['label'] }}</span>
                        <span class="text-sm font-bold text-gray-900">{{ $seg['count'] }}</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2">
                        <div class="bg-{{ $seg['color'] }}-500 h-2 rounded-full transition-all" style="width: {{ ($seg['count'] / $segmentTotal) * 100 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Top Customers -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900 mb-6">Top Spenders</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="border-b border-gray-100">
                            <th class="pb-3 text-left text-xs font-bold text-gray-500 uppercase">#</th>
                            <th class="pb-3 text-left text-xs font-bold text-gray-500 uppercase">Customer</th>
                            <th class="pb-3 text-left text-xs font-bold text-gray-500 uppercase">Orders</th>
                            <th class="pb-3 text-left text-xs font-bold text-gray-500 uppercase">Visits</th>
                            <th class="pb-3 text-right text-xs font-bold text-gray-500 uppercase">Total Spent</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($topCustomers as $customer)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-3 text-sm font-bold text-gray-400">{{ $loop->iteration }}</td>
                            <td class="py-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 text-xs font-bold">
                                        {{ strtoupper(substr($customer->name ?? 'G', 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-900">{{ $customer->name ?? 'Guest' }}</p>
                                        <p class="text-xs text-gray-400">{{ $customer->phone ?? $customer->email ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 text-sm text-gray-600">{{ $customer->total_orders }}</td>
                            <td class="py-3 text-sm text-gray-600">{{ $customer->visit_count }}</td>
                            <td class="py-3 text-sm font-bold text-gray-900 text-right">₹{{ number_format($customer->total_spent, 0) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-sm text-gray-400">No customer data yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <h3 class="text-lg font-bold text-gray-900 mb-6">Recent Visitors</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            @forelse($recentCustomers as $recent)
            <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 hover:bg-orange-50 transition-colors">
                <div class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 font-bold">
                    {{ strtoupper(substr($recent->name ?? 'G', 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-gray-900 truncate">{{ $recent->name ?? 'Guest' }}</p>
                    <p class="text-xs text-gray-400">{{ $recent->last_visit_at ? $recent->last_visit_at->diffForHumans() : 'N/A' }}</p>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-6 text-sm text-gray-400">No recent visitors.</div>
            @endforelse
        </div>
    </div>
</div>
