<div class="space-y-6 pb-12">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Customer Reviews</h1>
            <p class="text-gray-500 mt-1">See what your customers are saying and manage public feedback.</p>
        </div>
        <select wire:model.live="ratingFilter" class="rounded-xl border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm focus:border-orange-500 focus:ring-orange-500">
            <option value="all">All Ratings</option>
            <option value="5">5 Stars</option>
            <option value="4">4 Stars</option>
            <option value="3">3 Stars</option>
            <option value="2">2 Stars</option>
            <option value="1">1 Star</option>
        </select>
    </div>

    <!-- Analytics Dashboard -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Average Ratings -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
            <div>
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Average Rating</h3>
                <div class="flex items-baseline gap-2 mt-2">
                    <span class="text-5xl font-black text-gray-900">{{ number_format($stats->avg_rating ?? 0, 1) }}</span>
                    <span class="text-gray-400 text-sm">/ 5.0</span>
                </div>
                <!-- Stars -->
                <div class="flex items-center gap-1 text-yellow-400 mt-3">
                    @php $avg = round($stats->avg_rating ?? 0); @endphp
                    @for($i = 1; $i <= 5; $i++)
                    <svg class="h-5 w-5 {{ $i <= $avg ? 'fill-current' : 'text-gray-200' }}" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                    @endfor
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4 border-t border-gray-100 pt-4 mt-6">
                <div>
                    <span class="text-xs text-gray-400 font-bold block uppercase">Food Quality</span>
                    <span class="text-lg font-extrabold text-gray-800">{{ number_format($stats->avg_food ?? 0, 1) }} ★</span>
                </div>
                <div>
                    <span class="text-xs text-gray-400 font-bold block uppercase">Service</span>
                    <span class="text-lg font-extrabold text-gray-800">{{ number_format($stats->avg_service ?? 0, 1) }} ★</span>
                </div>
            </div>
        </div>

        <!-- Rating Distribution -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Rating Distribution</h3>
            <div class="space-y-2.5">
                @php $totalReviews = max($stats->total_count ?? 0, 1); @endphp
                @for($stars = 5; $stars >= 1; $stars--)
                @php
                    $count = $distribution[$stars] ?? 0;
                    $percent = ($count / $totalReviews) * 100;
                @endphp
                <div class="flex items-center gap-3">
                    <span class="text-sm font-semibold text-gray-600 w-12">{{ $stars }} Star</span>
                    <div class="flex-1 bg-gray-100 rounded-full h-2">
                        <div class="bg-yellow-400 h-2 rounded-full transition-all" style="width: {{ $percent }}%"></div>
                    </div>
                    <span class="text-sm text-gray-400 font-semibold w-8 text-right">{{ $count }}</span>
                </div>
                @endfor
            </div>
        </div>
    </div>

    <!-- Reviews List -->
    <div class="bg-white shadow-sm border border-gray-200 rounded-2xl overflow-hidden">
        <ul role="list" class="divide-y divide-gray-100">
            @forelse($reviews as $review)
            <li class="p-6 hover:bg-gray-50/50 transition-colors">
                <div class="flex items-start justify-between gap-4">
                    <div class="space-y-2 flex-1">
                        <!-- Sender & Timestamp -->
                        <div class="flex items-center gap-3">
                            <span class="inline-flex items-center px-2 py-1 rounded bg-gray-100 text-gray-800 text-xs font-extrabold uppercase">
                                {{ $review->is_anonymous ? 'Anonymous' : ($review->customer->name ?? 'Guest') }}
                            </span>
                            <span class="text-xs text-gray-400 font-semibold">{{ $review->created_at->diffForHumans() }}</span>
                            @if($review->is_featured)
                            <span class="inline-flex items-center gap-1 text-[10px] font-bold text-orange-600 bg-orange-50 px-2 py-0.5 rounded-full">
                                ★ Featured
                            </span>
                            @endif
                        </div>
                        
                        <!-- Stars -->
                        <div class="flex items-center gap-1 text-yellow-400">
                            @for($i = 1; $i <= 5; $i++)
                            <svg class="h-4 w-4 {{ $i <= $review->overall_rating ? 'fill-current' : 'text-gray-200' }}" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                            @endfor
                            <span class="text-xs text-gray-400 font-semibold ml-2">(Food: {{ $review->food_rating }}, Service: {{ $review->service_rating }})</span>
                        </div>

                        <!-- Comment -->
                        @if($review->comment)
                        <p class="text-sm font-semibold text-gray-700 leading-relaxed italic">"{{ $review->comment }}"</p>
                        @endif

                        <!-- Response -->
                        @if($review->response)
                        <div class="bg-orange-50 border-l-2 border-orange-400 p-3 rounded-r-xl mt-3 space-y-1">
                            <span class="text-[10px] font-bold text-orange-700 uppercase tracking-wider">Owner's Reply:</span>
                            <p class="text-xs text-gray-700 leading-relaxed font-semibold">"{{ $review->response }}"</p>
                        </div>
                        @endif
                    </div>

                    <!-- Order and Quick Actions -->
                    <div class="text-right space-y-3 flex-shrink-0">
                        @if($review->order)
                        <span class="inline-flex items-center rounded bg-gray-50 px-2 py-1 text-xs font-bold text-gray-600 ring-1 ring-inset ring-gray-200">
                            Order #{{ $review->order->order_number }}
                        </span>
                        @endif
                        
                        <div class="flex items-center gap-2 justify-end">
                            <button wire:click="openReplyModal({{ $review->id }})" class="px-3 py-1 bg-white border border-gray-300 rounded-lg text-xs font-bold text-gray-700 hover:bg-gray-50">
                                {{ $review->response ? 'Edit Reply' : 'Reply' }}
                            </button>
                            <button wire:click="toggleFeatured({{ $review->id }})" class="p-1.5 hover:bg-gray-100 rounded-lg text-gray-400 hover:text-orange-500" title="{{ $review->is_featured ? 'Unfeature' : 'Feature' }}">
                                <svg class="w-4 h-4 {{ $review->is_featured ? 'fill-orange-500 text-orange-500' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" /></svg>
                            </button>
                            <button wire:confirm="Delete this review?" wire:click="deleteReview({{ $review->id }})" class="p-1.5 hover:bg-red-50 rounded-lg text-red-600">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </li>
            @empty
            <li class="p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
                <h3 class="mt-2 text-sm font-bold text-gray-900">No reviews found</h3>
                <p class="mt-1 text-sm text-gray-500">Wait for customer feedback or invite them to rate their experience.</p>
            </li>
            @endforelse
        </ul>
        @if($reviews->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $reviews->links() }}
        </div>
        @endif
    </div>

    <!-- Reply Modal -->
    @if($showReplyModal)
    <div style="position:fixed;top:0;left:0;right:0;bottom:0;z-index:9999;display:flex;align-items:center;justify-content:center;">
        <div wire:click="$set('showReplyModal', false)" style="position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5);"></div>
        <div style="position:relative;z-index:10000;width:100%;max-width:480px;max-height:90vh;overflow-y:auto;margin:1rem;" class="bg-white rounded-2xl shadow-2xl">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-black text-gray-900">Reply to Review</h3>
                    <button wire:click="$set('showReplyModal', false)" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <div class="space-y-4">
                    <div class="bg-gray-50 p-4 rounded-xl text-sm border border-gray-100 italic">
                        "{{ $selectedReview->comment ?? 'No comment provided' }}"
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Your Response</label>
                        <textarea wire:model="ownerResponse" rows="4" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm" placeholder="Thank you for your feedback! We hope to serve you again soon..."></textarea>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-4 flex flex-row-reverse gap-3 rounded-b-2xl">
                <button wire:click="saveResponse" class="inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2 bg-orange-600 text-sm font-bold text-white hover:bg-orange-700">
                    Send Reply
                </button>
                <button wire:click="$set('showReplyModal', false)" class="inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Cancel
                </button>
            </div>
        </div>
    </div>
    @endif
</div>
