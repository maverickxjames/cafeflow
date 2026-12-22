<div>
    @section('page-title', 'Restaurants')

    <!-- Flash message -->
    @if (session()->has('message'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-between">
            <span>{{ session('message') }}</span>
            <button class="text-emerald-400 hover:text-white" onclick="this.parentElement.remove()">✕</button>
        </div>
    @endif

    <!-- Controls Row -->
    <div class="flex flex-col md:flex-row gap-4 justify-between items-center bg-[#0e1322] border border-gray-800 rounded-2xl p-4 mb-6 shadow-lg">
        <!-- Search -->
        <div class="relative w-full md:w-80">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </span>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search by name, email..." class="pl-10 w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white placeholder-gray-500 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
        </div>

        <!-- Filter -->
        <div class="flex items-center gap-3 w-full md:w-auto justify-end">
            <span class="text-sm text-gray-400 font-medium">Status:</span>
            <select wire:model.live="statusFilter" class="bg-gray-900 border-gray-800 rounded-xl text-sm text-white py-2 px-3 focus:border-indigo-500">
                <option value="all">All Statuses</option>
                <option value="pending">Pending Onboarding</option>
                <option value="approved">Approved</option>
                <option value="rejected">Rejected</option>
            </select>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-[#0e1322] border border-gray-800 rounded-2xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-800">
                <thead>
                    <tr class="bg-gray-900/50">
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Restaurant</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Contact Info</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Plan Tiers</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Active</th>
                        <th scope="col" class="px-6 py-4 class-right text-xs font-semibold text-gray-400 uppercase tracking-wider text-right pr-6">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800/60">
                    @forelse($restaurants as $restaurant)
                        <tr class="hover:bg-white/[0.01] transition-all">
                            <!-- Restaurant Details -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-xl bg-gradient-to-tr from-indigo-500/10 to-purple-500/10 border border-gray-800 flex items-center justify-center font-bold text-indigo-400 text-sm uppercase">
                                        {{ substr($restaurant->name, 0, 2) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-white">{{ $restaurant->name }}</div>
                                        <div class="text-xs text-gray-400">{{ $restaurant->address }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- Contact Info -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-white">{{ $restaurant->email }}</div>
                                <div class="text-xs text-gray-400">{{ $restaurant->phone }}</div>
                            </td>

                            <!-- Plan Tier -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-medium text-gray-300">
                                        {{ $restaurant->activeSubscription()?->plan->name ?? 'No Plan' }}
                                    </span>
                                    <button wire:click="openPlanModal({{ $restaurant->id }})" class="p-1 rounded bg-gray-800 hover:bg-gray-700 text-indigo-400 hover:text-indigo-300" title="Edit Plan">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </button>
                                </div>
                            </td>

                            <!-- Status Badge -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 inline-flex text-[10px] leading-5 font-semibold rounded-full border 
                                    @if($restaurant->status === 'approved') bg-emerald-500/10 text-emerald-400 border-emerald-500/20 
                                    @elseif($restaurant->status === 'pending') bg-amber-500/10 text-amber-400 border-amber-500/20 
                                    @else bg-rose-500/10 text-rose-400 border-rose-500/20 @endif">
                                    {{ ucfirst($restaurant->status) }}
                                </span>
                            </td>

                            <!-- Active Toggle -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button wire:click="toggleActive({{ $restaurant->id }})" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none {{ $restaurant->is_active ? 'bg-indigo-600' : 'bg-gray-800' }}">
                                    <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ $restaurant->is_active ? 'translate-x-5' : 'translate-x-0' }}"></span>
                                </button>
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button wire:click="openReview({{ $restaurant->id }})" class="px-3 py-1.5 rounded-lg bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 hover:bg-indigo-500 hover:text-white transition duration-200">
                                    Review
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">No restaurants match criteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-6 border-t border-gray-800">
            {{ $restaurants->links() }}
        </div>
    </div>

    <!-- Review Compliance Documents Modal -->
    <div x-data="{ open: @entangle('showReviewModal') }" x-show="open" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto px-4" style="display: none;">
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="open = false"></div>
        
        <div class="bg-[#0e1424] border border-gray-800 rounded-2xl w-full max-w-xl overflow-hidden shadow-2xl relative z-10" x-show="open" x-transition>
            <div class="px-6 py-4 border-b border-gray-800 flex items-center justify-between bg-gray-900/50">
                <h3 class="text-base font-semibold text-white">Review Compliance Details</h3>
                <button @click="open = false" class="text-gray-400 hover:text-white">
                    ✕
                </button>
            </div>

            @if($selectedRestaurant)
                <div class="p-6 space-y-4">
                    <div>
                        <h4 class="text-sm font-semibold text-white">{{ $selectedRestaurant->name }}</h4>
                        <p class="text-xs text-gray-400">{{ $selectedRestaurant->email }} | {{ $selectedRestaurant->phone }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4 pt-2">
                        <div class="p-3 bg-gray-900 border border-gray-800 rounded-xl">
                            <span class="text-[10px] uppercase font-bold tracking-wider text-gray-400 block mb-1">GST Registration</span>
                            <span class="text-sm text-white font-semibold">{{ $selectedRestaurant->gst_number ?: 'N/A' }}</span>
                        </div>
                        <div class="p-3 bg-gray-900 border border-gray-800 rounded-xl">
                            <span class="text-[10px] uppercase font-bold tracking-wider text-gray-400 block mb-1">Food License (FSSAI)</span>
                            <span class="text-sm text-white font-semibold">{{ $selectedRestaurant->food_license_number ?: 'N/A' }}</span>
                        </div>
                    </div>

                    @if($selectedRestaurant->food_license_document)
                        <div class="p-4 bg-gray-900 border border-gray-800 rounded-xl flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <svg class="h-8 w-8 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                                <div>
                                    <div class="text-xs font-semibold text-white">License Document</div>
                                    <div class="text-[10px] text-gray-500">File uploaded on registration</div>
                                </div>
                            </div>
                            <a href="{{ asset('storage/' . $selectedRestaurant->food_license_document) }}" target="_blank" class="text-xs font-semibold text-indigo-400 hover:text-indigo-300">
                                View File →
                            </a>
                        </div>
                    @endif

                    <div class="space-y-1.5">
                        <label class="text-xs font-medium text-gray-400">Onboarding Status Comments</label>
                        <textarea wire:model="onboardingNotes" rows="3" placeholder="Add custom notes, reasons for rejection, or review comments..." class="w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white focus:border-indigo-500"></textarea>
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-gray-800 bg-gray-900/50 flex justify-between gap-3">
                    <button wire:click="rejectRestaurant" class="px-4 py-2 text-sm font-semibold rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-400 hover:bg-rose-500 hover:text-white transition">
                        Reject Onboarding
                    </button>
                    <div class="flex gap-2">
                        <button @click="open = false" class="px-4 py-2 text-sm font-semibold rounded-xl bg-gray-800 text-gray-300 hover:bg-gray-700 transition">
                            Cancel
                        </button>
                        <button wire:click="approveRestaurant" class="px-4 py-2 text-sm font-semibold rounded-xl bg-indigo-600 text-white hover:bg-indigo-500 shadow-md shadow-indigo-600/10 transition">
                            Approve & Onboard
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Edit Subscription Plan Modal -->
    <div x-data="{ open: @entangle('showPlanModal') }" x-show="open" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto px-4" style="display: none;">
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="open = false"></div>
        
        <div class="bg-[#0e1424] border border-gray-800 rounded-2xl w-full max-w-md overflow-hidden shadow-2xl relative z-10" x-show="open" x-transition>
            <div class="px-6 py-4 border-b border-gray-800 flex items-center justify-between bg-gray-900/50">
                <h3 class="text-base font-semibold text-white">Modify Plan Tier</h3>
                <button @click="open = false" class="text-gray-400 hover:text-white">✕</button>
            </div>

            @if($selectedRestaurant)
                <div class="p-6 space-y-4">
                    <div>
                        <span class="text-[10px] font-bold text-indigo-400 uppercase tracking-widest block mb-1">Restaurant</span>
                        <h4 class="text-sm font-semibold text-white">{{ $selectedRestaurant->name }}</h4>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-semibold text-gray-400">Select SaaS Tier</label>
                        <select wire:model="selectedPlanId" class="w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white focus:border-indigo-500">
                            <option value="">Select a plan...</option>
                            @foreach($plans as $plan)
                                <option value="{{ $plan->id }}">{{ $plan->name }} (₹{{ $plan->price }}/mo)</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-gray-800 bg-gray-900/50 flex justify-end gap-2">
                    <button @click="open = false" class="px-4 py-2 text-sm font-semibold rounded-xl bg-gray-800 text-gray-300 hover:bg-gray-700 transition">
                        Cancel
                    </button>
                    <button wire:click="updatePlan" class="px-4 py-2 text-sm font-semibold rounded-xl bg-indigo-600 text-white hover:bg-indigo-500 shadow-md shadow-indigo-600/10 transition">
                        Update Subscription
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>
