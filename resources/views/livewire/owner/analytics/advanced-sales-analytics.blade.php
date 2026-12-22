<div class="space-y-6 pb-12">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Business Insights</h1>
            <p class="text-gray-500 mt-1">Real-time performance metrics and sales trends.</p>
        </div>
        <div class="flex items-center gap-3">
            <div wire:loading class="flex items-center text-orange-600 text-sm font-medium">
                <svg class="animate-spin -ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Syncing...
            </div>
            <select wire:model.live="period" class="rounded-xl border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm transition-all focus:border-orange-500 focus:ring-orange-500">
                <option value="today">Today</option>
                <option value="yesterday">Yesterday</option>
                <option value="7">Last 7 Days</option>
                <option value="30">Last 30 Days</option>
                <option value="90">Last 90 Days</option>
            </select>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Revenue -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 transition-all hover:shadow-md">
            <div class="flex items-center justify-between">
                <div class="bg-orange-50 p-3 rounded-xl">
                    <svg class="w-6 h-6 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div class="flex items-center gap-1 {{ $comparison['revenue_change'] >= 0 ? 'text-green-600' : 'text-red-600' }} text-sm font-bold bg-opacity-10 rounded-full px-2 py-1">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $comparison['revenue_change'] >= 0 ? 'M5 10l7-7 7 7' : 'M19 14l-7 7-7-7' }}" />
                    </svg>
                    {{ abs($comparison['revenue_change']) }}%
                </div>
            </div>
            <div class="mt-4">
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Gross Revenue</p>
                <h2 class="text-3xl font-black text-gray-900 mt-1">₹{{ number_format($metrics['revenue'], 2) }}</h2>
                <p class="text-xs text-gray-400 mt-2">vs previous period</p>
            </div>
        </div>

        <!-- Orders -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 transition-all hover:shadow-md">
            <div class="flex items-center justify-between">
                <div class="bg-blue-50 p-3 rounded-xl">
                    <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                </div>
                <div class="flex items-center gap-1 {{ $comparison['orders_change'] >= 0 ? 'text-green-600' : 'text-red-600' }} text-sm font-bold rounded-full px-2 py-1">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $comparison['orders_change'] >= 0 ? 'M5 10l7-7 7 7' : 'M19 14l-7 7-7-7' }}" />
                    </svg>
                    {{ abs($comparison['orders_change']) }}%
                </div>
            </div>
            <div class="mt-4">
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Order Volume</p>
                <h2 class="text-3xl font-black text-gray-900 mt-1">{{ number_format($metrics['orders']) }}</h2>
                <p class="text-xs text-gray-400 mt-2">total completed orders</p>
            </div>
        </div>

        <!-- AOV -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 transition-all hover:shadow-md">
            <div class="flex items-center justify-between">
                <div class="bg-purple-50 p-3 rounded-xl">
                    <svg class="w-6 h-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                </div>
                <div class="flex items-center gap-1 {{ $comparison['aov_change'] >= 0 ? 'text-green-600' : 'text-red-600' }} text-sm font-bold rounded-full px-2 py-1">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $comparison['aov_change'] >= 0 ? 'M5 10l7-7 7 7' : 'M19 14l-7 7-7-7' }}" />
                    </svg>
                    {{ abs($comparison['aov_change']) }}%
                </div>
            </div>
            <div class="mt-4">
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Avg. Ticket Size</p>
                <h2 class="text-3xl font-black text-gray-900 mt-1">₹{{ number_format($metrics['aov'], 2) }}</h2>
                <p class="text-xs text-gray-400 mt-2">average revenue per order</p>
            </div>
        </div>
    </div>

    <!-- Main Chart & Sidebar Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Sales Chart -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Revenue Velocity</h3>
                    <p class="text-xs text-gray-400">Fluctuation over selected period</p>
                </div>
                <span class="px-2 py-1 bg-gray-50 text-[10px] font-bold text-gray-400 uppercase rounded tracking-widest">Interactive</span>
            </div>
            <div wire:ignore class="relative h-[400px]">
                <div x-data="advancedSalesChart()" 
                     x-init="initChart()"
                     data-chart-data="{{ json_encode($chartData) }}"
                     class="h-full">
                    <canvas x-ref="canvas"></canvas>
                </div>
            </div>
        </div>

        <!-- Top Items List -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900 mb-6">Star Products</h3>
            <div class="space-y-4">
                @forelse($topItems as $item)
                <div class="flex items-center gap-4 group cursor-pointer">
                    <div class="w-10 h-10 rounded-lg bg-orange-50 flex items-center justify-center text-orange-600 font-bold group-hover:bg-orange-600 group-hover:text-white transition-all">
                        {{ $loop->iteration }}
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-bold text-gray-800">{{ $item->item_name }}</p>
                        <p class="text-xs text-gray-400">{{ $item->total_qty }} units sold</p>
                    </div>
                    <div class="text-right text-sm font-black text-gray-900">
                        ₹{{ number_format($item->total_revenue, 0) }}
                    </div>
                </div>
                @empty
                <p class="text-center text-gray-400 py-10">No items found.</p>
                @endforelse
            </div>
            <button class="w-full mt-8 py-3 rounded-xl bg-gray-50 text-gray-600 text-sm font-bold hover:bg-gray-100 transition-all">View All Products</button>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('alpine:init', () => {
            if (Alpine.data('advancedSalesChart')) return;

            Alpine.data('advancedSalesChart', () => ({
                chart: null,
                initChart() {
                    const initialData = JSON.parse(this.$el.getAttribute('data-chart-data'));
                    const ctx = this.$refs.canvas.getContext('2d');
                    
                    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
                    gradient.addColorStop(0, 'rgba(249, 115, 22, 0.25)');
                    gradient.addColorStop(1, 'rgba(249, 115, 22, 0.0)');

                    this.chart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: initialData.labels,
                            datasets: [{
                                label: 'Revenue',
                                data: initialData.data,
                                borderColor: '#f97316',
                                backgroundColor: gradient,
                                fill: true,
                                tension: 0.4,
                                borderWidth: 3,
                                pointRadius: 0,
                                pointHoverRadius: 6,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false },
                                tooltip: {
                                    backgroundColor: '#000',
                                    padding: 12,
                                    cornerRadius: 8,
                                    displayColors: false,
                                    callbacks: {
                                        label: (context) => ` ₹${context.parsed.y.toLocaleString()}`
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    grid: { color: 'rgba(0,0,0,0.05)' },
                                    ticks: {
                                        callback: (value) => `₹${value}`,
                                        color: '#94a3b8',
                                        font: { size: 10 }
                                    }
                                },
                                x: {
                                    grid: { display: false },
                                    ticks: { color: '#94a3b8', font: { size: 10 } }
                                }
                            }
                        }
                    });

                    // Watch for data attribute changes from Livewire
                    this.$watch('$el.getAttribute("data-chart-data")', (value) => {
                        const newData = JSON.parse(value);
                        this.chart.data.labels = newData.labels;
                        this.chart.data.datasets[0].data = newData.data;
                        this.chart.update();
                    });
                }
            }));
        });
    </script>
    @endpush
</div>
