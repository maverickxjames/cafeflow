<div class="space-y-6 pb-12">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Peak Hour Analytics</h1>
            <p class="text-gray-500 mt-1">Identify your busiest times to optimize staffing and inventory.</p>
        </div>
        <select wire:model.live="period" class="rounded-xl border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm focus:border-orange-500 focus:ring-orange-500">
            <option value="7">Last 7 Days</option>
            <option value="30">Last 30 Days</option>
            <option value="90">Last 90 Days</option>
        </select>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-3">
                <div class="bg-orange-50 p-2.5 rounded-xl">
                    <svg class="w-5 h-5 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase">Busiest Hour</p>
                    <p class="text-2xl font-black text-gray-900">{{ $busiestHour ? str_pad($busiestHour->hour, 2, '0', STR_PAD_LEFT) . ':00' : 'N/A' }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-3">
                <div class="bg-blue-50 p-2.5 rounded-xl">
                    <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase">Busiest Day</p>
                    <p class="text-2xl font-black text-gray-900">{{ $busiestDay->day_name ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-3">
                <div class="bg-green-50 p-2.5 rounded-xl">
                    <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase">Total Orders</p>
                    <p class="text-2xl font-black text-gray-900">{{ number_format($totalOrders) }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-3">
                <div class="bg-purple-50 p-2.5 rounded-xl">
                    <svg class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase">Avg Orders/Day</p>
                    <p class="text-2xl font-black text-gray-900">{{ $avgPerDay }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Heatmap -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-lg font-bold text-gray-900">Order Heatmap</h3>
                <p class="text-xs text-gray-400">Orders by day of week and hour — darker = more orders</p>
            </div>
            <div class="flex items-center gap-2 text-xs text-gray-400">
                <span>Low</span>
                <div class="flex gap-0.5">
                    <div class="w-4 h-4 rounded bg-orange-50"></div>
                    <div class="w-4 h-4 rounded bg-orange-200"></div>
                    <div class="w-4 h-4 rounded bg-orange-400"></div>
                    <div class="w-4 h-4 rounded bg-orange-600"></div>
                    <div class="w-4 h-4 rounded bg-orange-800"></div>
                </div>
                <span>High</span>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr>
                        <th class="p-1 text-xs font-bold text-gray-500 text-left w-12"></th>
                        @for($h = 6; $h < 24; $h++)
                        <th class="p-1 text-[10px] font-semibold text-gray-400 text-center">{{ str_pad($h, 2, '0', STR_PAD_LEFT) }}</th>
                        @endfor
                    </tr>
                </thead>
                <tbody>
                    @foreach($dayNames as $day)
                    <tr>
                        <td class="p-1 text-xs font-bold text-gray-600">{{ $day }}</td>
                        @for($h = 6; $h < 24; $h++)
                        @php
                            $count = $heatmap[$day][$h] ?? 0;
                            $intensity = $maxOrders > 0 ? $count / $maxOrders : 0;
                            if ($count === 0) $bg = 'bg-gray-50';
                            elseif ($intensity < 0.2) $bg = 'bg-orange-100';
                            elseif ($intensity < 0.4) $bg = 'bg-orange-200';
                            elseif ($intensity < 0.6) $bg = 'bg-orange-300';
                            elseif ($intensity < 0.8) $bg = 'bg-orange-500 text-white';
                            else $bg = 'bg-orange-700 text-white';
                        @endphp
                        <td class="p-0.5">
                            <div class="w-full h-8 rounded flex items-center justify-center text-[10px] font-bold {{ $bg }}" title="{{ $day }} {{ str_pad($h, 2, '0', STR_PAD_LEFT) }}:00 — {{ $count }} orders">
                                {{ $count ?: '' }}
                            </div>
                        </td>
                        @endfor
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Hourly Distribution Bar -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <h3 class="text-lg font-bold text-gray-900 mb-2">Hourly Distribution</h3>
        <p class="text-xs text-gray-400 mb-6">Total orders received at each hour across the period</p>
        <div class="flex items-end gap-1 h-48">
            @php $maxHourly = max(1, max($hourlyChart['data'])); @endphp
            @foreach($hourlyChart['data'] as $i => $val)
            @php
                $height = ($val / $maxHourly) * 100;
                $hour = $i;
            @endphp
            <div class="flex-1 flex flex-col items-center gap-1 group relative">
                <div class="w-full rounded-t transition-all {{ $val > 0 ? 'bg-orange-400 hover:bg-orange-600' : 'bg-gray-100' }}" style="height: {{ max($height, 2) }}%" title="{{ str_pad($hour, 2, '0', STR_PAD_LEFT) }}:00 — {{ $val }} orders"></div>
                @if($hour % 3 === 0)
                <span class="text-[9px] text-gray-400 font-semibold">{{ str_pad($hour, 2, '0', STR_PAD_LEFT) }}</span>
                @else
                <span class="text-[9px] text-transparent">.</span>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</div>
