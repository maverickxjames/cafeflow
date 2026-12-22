<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Restaurant Settings</h1>
        <p class="mt-1 text-sm text-gray-500">Update your restaurant's brand identity, details, and tax properties.</p>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Brand Identity (Logo Upload) -->
        <div class="space-y-6 lg:col-span-1">
            <div class="bg-white shadow-sm border border-gray-200 rounded-2xl p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Brand Logo</h3>
                
                <div class="space-y-4">
                    <div class="flex flex-col items-center justify-center">
                        <div class="relative w-36 h-36 rounded-2xl bg-gray-50 border-2 border-dashed border-gray-200 overflow-hidden flex items-center justify-center shadow-sm">
                            @if($logo)
                                <img src="{{ $logo->temporaryUrl() }}" class="w-full h-full object-cover">
                            @elseif($existingLogo)
                                <img src="{{ asset('storage/' . $existingLogo) }}" class="w-full h-full object-cover">
                            @else
                                <div class="text-center p-3 text-gray-400">
                                    <svg class="mx-auto h-10 w-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span class="text-[10px] mt-1 block">No Logo Uploaded</span>
                                </div>
                            @endif

                            <div wire:loading wire:target="logo" class="absolute inset-0 bg-white/80 backdrop-blur-sm flex flex-col items-center justify-center">
                                <svg class="animate-spin h-6 w-6 text-orange-600" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span class="text-[10px] font-bold text-orange-700 mt-2">Uploading...</span>
                            </div>
                        </div>

                        <div class="mt-4 w-full">
                            <label class="block cursor-pointer">
                                <span class="inline-flex w-full justify-center items-center px-4 py-2 border border-orange-200 text-xs font-bold rounded-xl text-orange-700 bg-orange-50 hover:bg-orange-100 transition-all text-center">
                                    Choose Logo File
                                </span>
                                <input type="file" wire:model="logo" class="hidden">
                            </label>
                            <p class="text-[10px] text-gray-400 text-center mt-2">PNG, JPG, JPEG up to 1MB. Square 1:1 format recommended.</p>
                            @error('logo') <span class="text-red-500 text-xs mt-1 block text-center">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Restaurant Information Form -->
        <div class="space-y-6 lg:col-span-2">
            <form wire:submit.prevent="save" class="bg-white shadow-sm border border-gray-200 rounded-2xl overflow-hidden">
                <div class="p-6 space-y-6">
                    <h3 class="text-lg font-bold text-gray-900">General Information</h3>
                    
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <!-- Name -->
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-bold text-gray-700">Restaurant Name *</label>
                            <input type="text" wire:model="name" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
                            @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Support Email Address *</label>
                            <input type="email" wire:model="email" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
                            @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Phone -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Contact Phone Number *</label>
                            <input type="text" wire:model="phone" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
                            @error('phone') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Description -->
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-bold text-gray-700">Description / Tagline</label>
                            <textarea wire:model="description" rows="3" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm" placeholder="Tell customers about your kitchen, theme, or heritage..."></textarea>
                            @error('description') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Address -->
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-bold text-gray-700">Store Address *</label>
                            <input type="text" wire:model="address" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
                            @error('address') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Financials & Taxes</h3>
                        
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <!-- Tax Rate -->
                            <div>
                                <label class="block text-sm font-bold text-gray-700">Default CGST/SGST Tax Rate (%) *</label>
                                <div class="mt-1 relative rounded-xl shadow-sm">
                                    <input type="number" step="0.01" wire:model="tax_percentage" class="block w-full border-gray-300 rounded-xl pr-12 focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 sm:text-sm">%</span>
                                    </div>
                                </div>
                                @error('tax_percentage') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Service Charge Rate -->
                            <div>
                                <label class="block text-sm font-bold text-gray-700">Default Service Charge (%) *</label>
                                <div class="mt-1 relative rounded-xl shadow-sm">
                                    <input type="number" step="0.01" wire:model="service_charge_percentage" class="block w-full border-gray-300 rounded-xl pr-12 focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 sm:text-sm">%</span>
                                    </div>
                                </div>
                                @error('service_charge_percentage') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 px-6 py-4 flex flex-row-reverse gap-3 border-t border-gray-100">
                    <button type="submit" class="inline-flex justify-center rounded-xl border border-transparent shadow-sm px-6 py-2.5 bg-orange-600 text-sm font-bold text-white hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 cursor-pointer transition-all">
                        <span wire:loading.remove wire:target="save">Save Settings</span>
                        <span wire:loading wire:target="save" class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Saving...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
