<div class="space-y-6 pb-12">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Staff Efficiency</h1>
            <p class="text-gray-500 mt-1">Track order processing speed and completion rates.</p>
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
            <p class="text-xs font-medium text-gray-500 uppercase">Avg Accept Time</p>
            <p class="text-2xl font-black text-gray-900 mt-1">{{ $avgAcceptTime }} <span class="text-sm font-normal text-gray-400">min</span></p>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <p class="text-xs font-medium text-gray-500 uppercase">Avg Prep Time</p>
            <p class="text-2xl font-black text-gray-900 mt-1">{{ $avgPrepTime }} <span class="text-sm font-normal text-gray-400">min</span></p>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <p class="text-xs font-medium text-gray-500 uppercase">Avg Total Time</p>
            <p class="text-2xl font-black text-gray-900 mt-1">{{ $avgTotalTime }} <span class="text-sm font-normal text-gray-400">min</span></p>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <p class="text-xs font-medium text-gray-500 uppercase">Completion Rate</p>
            <p class="text-2xl font-black text-gray-900 mt-1">{{ $completionRate }}%</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Speed Distribution -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900 mb-6">Service Speed Distribution</h3>
            <div class="space-y-4">
                @php
                    $total = max($fast + $medium + $slow, 1);
                @endphp
                <div>
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-sm font-semibold text-green-600">Fast (< 15 min)</span>
                        <span class="text-sm font-bold text-gray-900">{{ $fast }} orders</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2.5">
                        <div class="bg-green-500 h-2.5 rounded-full" style="width: {{ ($fast / $total) * 100 }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-sm font-semibold text-orange-600">Normal (15 - 30 min)</span>
                        <span class="text-sm font-bold text-gray-900">{{ $medium }} orders</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2.5">
                        <div class="bg-orange-400 h-2.5 rounded-full" style="width: {{ ($medium / $total) * 100 }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-sm font-semibold text-red-600">Slow (> 30 min)</span>
                        <span class="text-sm font-bold text-gray-900">{{ $slow }} orders</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2.5">
                        <div class="bg-red-500 h-2.5 rounded-full" style="width: {{ ($slow / $total) * 100 }}%"></div>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 p-4 bg-gray-50 rounded-xl border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Priority Orders</p>
                        <p class="text-xl font-black text-orange-600 mt-1">{{ $priorityOrders }}</p>
                    </div>
                    <svg class="w-8 h-8 text-orange-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                </div>
            </div>
        </div>

        <!-- Trend Chart -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900 mb-2">Service Time Trend</h3>
            <p class="text-xs text-gray-400 mb-6">Average completion time (min) per day</p>
            
            <div class="overflow-x-auto pb-4">
                <div class="flex items-end gap-1 h-48 min-w-[300px]">
                    @php 
                        $rawMax = $dailyEfficiency->max('avg_time');
                        $maxTime = $rawMax > 0 ? $rawMax : 30; 
                    @endphp
                    @forelse($dailyEfficiency as $day)
                    <div class="flex-1 flex flex-col items-center group relative min-w-[20px]">
                        <div class="w-full bg-orange-400 hover:bg-orange-600 rounded-t transition-all" style="height: {{ ($day->avg_time / $maxTime) * 100 }}%" title="{{ \Carbon\Carbon::parse($day->date)->format('M d') }}: {{ round($day->avg_time, 1) }} min"></div>
                        <span class="text-[8px] text-gray-400 font-bold rotate-45 mt-2 whitespace-nowrap">{{ \Carbon\Carbon::parse($day->date)->format('m/d') }}</span>
                    </div>
                    @empty
                    <div class="w-full h-full flex items-center justify-center text-gray-300">No data available</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Details -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <h3 class="text-lg font-bold text-gray-900 mb-6">Staff Performance Summary</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="flex items-start gap-4">
                <div class="bg-green-100 p-3 rounded-2xl">
                    <svg class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div>
                    <h4 class="font-bold text-gray-900">Order Success</h4>
                    <p class="text-sm text-gray-500 mt-1">You completed <span class="font-bold text-gray-900">{{ $completedCount }}</span> orders and only <span class="font-bold text-red-500">{{ $cancelledOrders }}</span> were cancelled in this period.</p>
                </div>
            </div>
            <div class="flex items-start gap-4">
                <div class="bg-blue-100 p-3 rounded-2xl">
                    <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                </div>
                <div>
                    <h4 class="font-bold text-gray-900">Efficiency Insights</h4>
                    <p class="text-sm text-gray-500 mt-1">Average prep time is <span class="font-bold text-gray-900">{{ $avgPrepTime }} min</span>. Focusing on the "Accept" to "Ready" transition could save time.</p>
                </div>
            </div>
        </div>
    </div>
</div>
