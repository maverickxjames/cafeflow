<div class="space-y-6">
    <div class="sm:flex sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Upgrade Your Plan</h1>
            <p class="mt-2 text-sm text-gray-700">Unlock powerful features to grow your restaurant business.</p>
        </div>
        
        <!-- Environment Sandbox/Live Badge -->
        <div class="mt-4 sm:mt-0">
            @php $mode = \App\Models\Setting::get('razorpay_mode', 'test'); @endphp
            @if($mode === 'test')
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800 border border-amber-200">
                    <span class="w-1.5 h-1.5 mr-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                    Razorpay Sandbox Mode
                </span>
            @else
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 border border-emerald-200">
                    <span class="w-1.5 h-1.5 mr-1.5 rounded-full bg-emerald-500"></span>
                    Razorpay Production Mode
                </span>
            @endif
        </div>
    </div>

    @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-400 p-4 rounded-xl shadow-sm">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-red-700 font-semibold">{{ session('error') }}</p>
                </div>
            </div>
        </div>
    @endif

    <div class="mt-8 space-y-4 sm:mt-12 sm:space-y-0 sm:grid sm:grid-cols-2 sm:gap-6 lg:max-w-4xl lg:mx-auto xl:max-w-none xl:mx-0 xl:grid-cols-3">
        @foreach($plans as $plan)
            <div class="border border-gray-200 rounded-2xl shadow-sm divide-y divide-gray-200 bg-white transition-all duration-200 hover:shadow-lg {{ $currentPlan && $currentPlan->id === $plan->id ? 'ring-2 ring-orange-500 border-transparent shadow-md' : '' }}">
                <div class="p-6">
                    <h2 class="text-lg leading-6 font-bold text-gray-900">{{ $plan->name }}</h2>
                    <p class="mt-4 text-sm text-gray-500 h-10">{{ $plan->description }}</p>
                    <p class="mt-6">
                        <span class="text-4xl font-extrabold text-gray-900">₹{{ number_format($plan->price, 0) }}</span>
                        <span class="text-base font-medium text-gray-500">/mo</span>
                    </p>
                    
                    @if($currentPlan && $currentPlan->id === $plan->id)
                        <button disabled class="mt-8 block w-full bg-orange-50 border border-orange-200 text-orange-700 rounded-xl py-3 text-sm font-bold text-center cursor-not-allowed">
                            Active Subscription Plan
                        </button>
                    @else
                        <button wire:click="selectPlan({{ $plan->id }})" wire:loading.attr="disabled" class="mt-8 block w-full bg-orange-600 border border-transparent rounded-xl py-3 text-sm font-bold text-white text-center hover:bg-orange-700 cursor-pointer transition-all shadow-sm">
                            <span wire:loading.remove wire:target="selectPlan({{ $plan->id }})">
                                {{ $currentPlan && $currentPlan->price > $plan->price ? 'Downgrade Plan' : 'Purchase Plan' }}
                            </span>
                            <span wire:loading wire:target="selectPlan({{ $plan->id }})" class="flex items-center justify-center gap-2">
                                <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Securing Checkout...
                            </span>
                        </button>
                    @endif
                </div>
                <div class="pt-6 pb-8 px-6">
                    <h3 class="text-xs font-bold text-gray-900 tracking-wide uppercase">What's included</h3>
                    <ul role="list" class="mt-6 space-y-4">
                        @foreach($plan->features as $feature)
                            <li class="flex space-x-3">
                                <svg class="flex-shrink-0 h-5 w-5 text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                                <span class="text-sm text-gray-500">{{ $feature->name }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Razorpay Checkout Integration Script -->
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('launch-razorpay', (eventData) => {
                const data = eventData[0];
                const options = {
                    key: data.key,
                    amount: data.amount,
                    currency: data.currency,
                    name: data.name,
                    description: data.description,
                    order_id: data.order_id,
                    handler: function (response) {
                        // Pass successful payment details back to Livewire component
                        @this.completePayment(
                            data.plan_id,
                            response.razorpay_payment_id,
                            response.razorpay_order_id,
                            response.razorpay_signature
                        );
                    },
                    prefill: {
                        name: data.prefill.name,
                        email: data.prefill.email,
                        contact: data.prefill.contact
                    },
                    theme: {
                        color: "#EA580C" // Orange accent
                    }
                };
                const rzp = new Razorpay(options);
                rzp.open();
            });
        });
    </script>
</div>
