<div class="space-y-6 pb-12">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Revenue Reports</h1>
            <p class="text-gray-500 mt-1">Detailed financial breakdown and daily performance.</p>
        </div>
        <select wire:model.live="period" class="rounded-xl border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm focus:border-orange-500 focus:ring-orange-500">
            <option value="today">Today</option>
            <option value="yesterday">Yesterday</option>
            <option value="7">Last 7 Days</option>
            <option value="30">Last 30 Days</option>
            <option value="90">Last 90 Days</option>
        </select>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-5">
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <p class="text-xs font-medium text-gray-500 uppercase">Gross Revenue</p>
            <p class="text-2xl font-black text-gray-900 mt-1">₹{{ number_format($totalRevenue, 2) }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <p class="text-xs font-medium text-gray-500 uppercase">Operating Expenses</p>
            <p class="text-2xl font-black text-rose-600 mt-1">₹{{ number_format($totalExpenses, 2) }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <p class="text-xs font-medium text-gray-500 uppercase">Net Profit</p>
            <p class="text-2xl font-black @if($netProfit >= 0) text-green-600 @else text-rose-600 @endif mt-1">₹{{ number_format($netProfit, 2) }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <p class="text-xs font-medium text-gray-500 uppercase">Total Orders</p>
            <p class="text-2xl font-black text-gray-900 mt-1">{{ number_format($totalOrders) }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <p class="text-xs font-medium text-gray-500 uppercase">Avg Order Value</p>
            <p class="text-2xl font-black text-gray-900 mt-1">₹{{ number_format($avgOrderValue, 2) }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <p class="text-xs font-medium text-gray-500 uppercase">Tax Collected</p>
            <p class="text-2xl font-black text-gray-900 mt-1">₹{{ number_format($totalTax, 2) }}</p>
        </div>
    </div>

    <!-- Best & Worst Day + Payment + Order Type -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Best/Worst Day -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900 mb-5">Performance Highlights</h3>
            <div class="space-y-4">
                @if($bestDay)
                <div class="p-4 rounded-xl bg-green-50 border border-green-100">
                    <p class="text-xs font-bold text-green-600 uppercase">🏆 Best Day</p>
                    <p class="text-lg font-black text-green-800 mt-1">₹{{ number_format($bestDay->revenue, 0) }}</p>
                    <p class="text-xs text-green-600 mt-1">{{ \Carbon\Carbon::parse($bestDay->date)->format('D, M d') }} · {{ $bestDay->orders }} orders</p>
                </div>
                @endif
                @if($worstDay)
                <div class="p-4 rounded-xl bg-red-50 border border-red-100">
                    <p class="text-xs font-bold text-red-600 uppercase">📉 Slowest Day</p>
                    <p class="text-lg font-black text-red-800 mt-1">₹{{ number_format($worstDay->revenue, 0) }}</p>
                    <p class="text-xs text-red-600 mt-1">{{ \Carbon\Carbon::parse($worstDay->date)->format('D, M d') }} · {{ $worstDay->orders }} orders</p>
                </div>
                @endif
                @if(!$bestDay && !$worstDay)
                <p class="text-sm text-gray-400 text-center py-4">No data for this period.</p>
                @endif
            </div>
        </div>

        <!-- Payment Methods -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900 mb-5">Payment Methods</h3>
            <div class="space-y-3">
                @php $maxPayment = $paymentMethods->max('total') ?: 1; @endphp
                @forelse($paymentMethods as $pm)
                <div>
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-sm font-semibold text-gray-700 capitalize">{{ $pm->method ?? 'Unknown' }}</span>
                        <span class="text-sm font-bold text-gray-900">₹{{ number_format($pm->total, 0) }}</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2">
                        <div class="bg-orange-500 h-2 rounded-full" style="width: {{ ($pm->total / $maxPayment) * 100 }}%"></div>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">{{ $pm->count }} transactions</p>
                </div>
                @empty
                <p class="text-sm text-gray-400 text-center py-4">No data.</p>
                @endforelse
            </div>
        </div>

        <!-- Order Statuses -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900 mb-5">Order Status</h3>
            <div class="space-y-3">
                @php $maxStatus = $orderStatuses->max('total') ?: 1; @endphp
                @forelse($orderStatuses as $os)
                <div>
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-sm font-semibold text-gray-700 capitalize">{{ $os->status }}</span>
                        <span class="text-sm font-bold text-gray-900">₹{{ number_format($os->total, 0) }}</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2">
                        <div class="bg-blue-500 h-2 rounded-full" style="width: {{ ($os->total / $maxStatus) * 100 }}%"></div>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">{{ $os->count }} orders</p>
                </div>
                @empty
                <p class="text-sm text-gray-400 text-center py-4">No data.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Daily Breakdown Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-900">Daily Breakdown</h3>
            <p class="text-xs text-gray-400 mt-1">Revenue and order details for each day in the selected period</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Orders</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Revenue</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Avg Order</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Tax</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Performance</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @php $maxDayRevenue = $dailyBreakdown->max('revenue') ?: 1; @endphp
                    @forelse($dailyBreakdown as $day)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-sm font-semibold text-gray-900">
                            {{ \Carbon\Carbon::parse($day->date)->format('D, M d') }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $day->orders }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-gray-900">₹{{ number_format($day->revenue, 2) }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">₹{{ number_format($day->avg_order, 0) }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">₹{{ number_format($day->tax_total, 2) }}</td>
                        <td class="px-6 py-4">
                            <div class="w-24 bg-gray-100 rounded-full h-2">
                                <div class="bg-orange-500 h-2 rounded-full" style="width: {{ ($day->revenue / $maxDayRevenue) * 100 }}%"></div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-400">No revenue data for this period.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
