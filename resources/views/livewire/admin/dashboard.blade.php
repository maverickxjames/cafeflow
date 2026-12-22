<div>
    @section('page-title', 'Overview')

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1: Total Restaurants -->
        <div class="bg-[#0e1322] border border-gray-800 rounded-2xl p-6 hover:border-indigo-500/30 transition-all duration-300 shadow-lg">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-400">Total Restaurants</span>
                <div class="p-2 bg-indigo-500/10 rounded-xl">
                    <svg class="h-6 w-6 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-3xl font-bold text-white">{{ $totalRestaurants }}</span>
                <span class="block text-xs text-gray-500 mt-1">Registered across platform</span>
            </div>
        </div>

        <!-- Card 2: Pending Approvals -->
        <div class="bg-[#0e1322] border border-gray-800 rounded-2xl p-6 hover:border-amber-500/30 transition-all duration-300 shadow-lg">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-400">Pending Approvals</span>
                <div class="p-2 bg-amber-500/10 rounded-xl">
                    <svg class="h-6 w-6 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-3xl font-bold text-white">{{ $pendingApprovals }}</span>
                @if($pendingApprovals > 0)
                    <span class="block text-xs text-amber-400 mt-1 font-medium animate-pulse">Needs immediate review</span>
                @else
                    <span class="block text-xs text-gray-500 mt-1">All queues caught up</span>
                @endif
            </div>
        </div>

        <!-- Card 3: Total System Users -->
        <div class="bg-[#0e1322] border border-gray-800 rounded-2xl p-6 hover:border-purple-500/30 transition-all duration-300 shadow-lg">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-400">System Users</span>
                <div class="p-2 bg-purple-500/10 rounded-xl">
                    <svg class="h-6 w-6 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-3xl font-bold text-white">{{ $totalUsers }}</span>
                <span class="block text-xs text-gray-500 mt-1">Staff, Owners & Admin</span>
            </div>
        </div>

        <!-- Card 4: Platform Revenue -->
        <div class="bg-[#0e1322] border border-gray-800 rounded-2xl p-6 hover:border-emerald-500/30 transition-all duration-300 shadow-lg">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-400">Total Payments Sum</span>
                <div class="p-2 bg-emerald-500/10 rounded-xl">
                    <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-3xl font-bold text-white">₹{{ number_format($totalRevenue, 2) }}</span>
                <span class="block text-xs text-gray-500 mt-1">All processed transactions</span>
            </div>
        </div>
    </div>

    <!-- Quick Operations and Recent Additions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-8">
        <!-- Recent Signups -->
        <div class="lg:col-span-2 bg-[#0e1322] border border-gray-800 rounded-2xl p-6 shadow-lg">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-white">Recent Registrations</h3>
                <a href="{{ route('admin.restaurants') }}" class="text-xs font-semibold text-indigo-400 hover:text-indigo-300">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-800">
                    <thead>
                        <tr>
                            <th scope="col" class="px-3 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Restaurant</th>
                            <th scope="col" class="px-3 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Plan</th>
                            <th scope="col" class="px-3 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-3 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Joined</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800/60">
                        @forelse($recentRestaurants as $restaurant)
                            <tr>
                                <td class="px-3 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="h-8 w-8 rounded bg-gray-800 flex items-center justify-center font-bold text-gray-300 text-xs uppercase">
                                            {{ substr($restaurant->name, 0, 2) }}
                                        </div>
                                        <div>
                                            <div class="text-sm font-semibold text-white">{{ $restaurant->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $restaurant->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap">
                                    <span class="text-xs font-medium text-gray-300">
                                        {{ $restaurant->activeSubscription()?->plan->name ?? 'No Plan' }}
                                    </span>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap">
                                    <span class="px-2.5 py-0.5 inline-flex text-[10px] leading-5 font-semibold rounded-full border 
                                        @if($restaurant->status === 'approved') bg-emerald-500/10 text-emerald-400 border-emerald-500/20 
                                        @elseif($restaurant->status === 'pending') bg-amber-500/10 text-amber-400 border-amber-500/20 
                                        @else bg-rose-500/10 text-rose-400 border-rose-500/20 @endif">
                                        {{ ucfirst($restaurant->status) }}
                                    </span>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-400">
                                    {{ $restaurant->created_at->format('M d, Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-3 py-8 text-center text-sm text-gray-500">No restaurants registered yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick actions -->
        <div class="bg-[#0e1322] border border-gray-800 rounded-2xl p-6 shadow-lg flex flex-col justify-between">
            <div>
                <h3 class="text-base font-semibold text-white mb-4">Quick Operations</h3>
                <div class="space-y-3">
                    <a href="{{ route('admin.restaurants') }}?status=pending" class="flex items-center justify-between p-3 rounded-xl bg-gray-900 border border-gray-800 hover:border-gray-700 transition">
                        <div class="flex items-center gap-3">
                            <div class="h-8 w-8 rounded-lg bg-amber-500/10 flex items-center justify-center text-amber-400">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-gray-300">Pending Reviews</span>
                        </div>
                        <span class="px-2 py-0.5 text-xs font-bold bg-amber-500/10 text-amber-400 rounded-full border border-amber-500/20">
                            {{ $pendingApprovals }}
                        </span>
                    </a>

                    <a href="{{ route('admin.users') }}" class="flex items-center justify-between p-3 rounded-xl bg-gray-900 border border-gray-800 hover:border-gray-700 transition">
                        <div class="flex items-center gap-3">
                            <div class="h-8 w-8 rounded-lg bg-indigo-500/10 flex items-center justify-center text-indigo-400">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-gray-300">Add Staff Account</span>
                        </div>
                        <svg class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>

                    <a href="{{ route('admin.settings') }}" class="flex items-center justify-between p-3 rounded-xl bg-gray-900 border border-gray-800 hover:border-gray-700 transition">
                        <div class="flex items-center gap-3">
                            <div class="h-8 w-8 rounded-lg bg-purple-500/10 flex items-center justify-center text-purple-400">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-gray-300">Edit Settings</span>
                        </div>
                        <svg class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Platform Branding -->
            <div class="mt-6 p-4 rounded-xl bg-gradient-to-tr from-indigo-900/40 to-purple-900/20 border border-indigo-500/10">
                <span class="text-xs font-semibold text-indigo-400 uppercase tracking-wider block mb-1">{{ \App\Models\Setting::get('app_name', 'Restogic') }} Platform</span>
                <p class="text-xs text-gray-400 leading-relaxed">
                    Access control, multi-restaurant management, live analytics dashboard, plan settings, and feature flags.
                </p>
            </div>
        </div>
    </div>
</div>
