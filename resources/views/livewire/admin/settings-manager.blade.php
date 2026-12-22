<div>
    @section('page-title', 'Global Settings')

    <!-- Flash message -->
    @if (session()->has('message'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-between">
            <span>{{ session('message') }}</span>
            <button class="text-emerald-400 hover:text-white" onclick="this.parentElement.remove()">✕</button>
        </div>
    @endif

    <form wire:submit.prevent="saveSettings" class="space-y-6">
        <!-- Main Panels Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left 2 columns: Config Form -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Section 1: Application Identity -->
                <div class="bg-[#0e1322] border border-gray-800 rounded-2xl p-6 shadow-lg space-y-4">
                    <h3 class="text-base font-semibold text-white">Platform Identity</h3>
                    <p class="text-xs text-gray-400">Configure application metadata and branding logo.</p>
                    
                    <div class="space-y-1.5">
                        <label class="text-xs font-semibold text-gray-400">Application Name</label>
                        <input wire:model="appName" type="text" placeholder="Restogic" class="w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white focus:border-indigo-500">
                        @error('appName') <span class="text-xs text-rose-400">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Section 2: Contact Support details -->
                <div class="bg-[#0e1322] border border-gray-800 rounded-2xl p-6 shadow-lg space-y-4">
                    <h3 class="text-base font-semibold text-white">Support & Communication</h3>
                    <p class="text-xs text-gray-400">Specify contact information displayed to end users and restaurant owners.</p>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1.5 col-span-2 sm:col-span-1">
                            <label class="text-xs font-semibold text-gray-400">Support Email</label>
                            <input wire:model="supportEmail" type="email" placeholder="support@restogic.com" class="w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white focus:border-indigo-500">
                            @error('supportEmail') <span class="text-xs text-rose-400">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-1.5 col-span-2 sm:col-span-1">
                            <label class="text-xs font-semibold text-gray-400">Support Phone</label>
                            <input wire:model="supportPhone" type="text" placeholder="+91 99999 99999" class="w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white focus:border-indigo-500">
                            @error('supportPhone') <span class="text-xs text-rose-400">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <!-- Section 3: Localization parameters -->
                <div class="bg-[#0e1322] border border-gray-800 rounded-2xl p-6 shadow-lg space-y-4">
                    <h3 class="text-base font-semibold text-white">Localization & Region</h3>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1.5 col-span-2 sm:col-span-1">
                            <label class="text-xs font-semibold text-gray-400">Default Currency</label>
                            <input wire:model="defaultCurrency" type="text" placeholder="INR" class="w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white focus:border-indigo-500">
                            @error('defaultCurrency') <span class="text-xs text-rose-400">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-1.5 col-span-2 sm:col-span-1">
                            <label class="text-xs font-semibold text-gray-400">Default Timezone</label>
                            <input wire:model="defaultTimezone" type="text" placeholder="Asia/Kolkata" class="w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white focus:border-indigo-500">
                            @error('defaultTimezone') <span class="text-xs text-rose-400">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <!-- Section 4: Gateway integrations -->
                <div class="bg-[#0e1322] border border-gray-800 rounded-2xl p-6 shadow-lg space-y-4">
                    <h3 class="text-base font-semibold text-white">Razorpay API Gateway</h3>
                    <p class="text-xs text-gray-400 font-medium text-amber-400">Warning: Changes here impact live transactions across all platform accounts.</p>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1.5 col-span-2 sm:col-span-1">
                            <label class="text-xs font-semibold text-gray-400">Razorpay Public API Key</label>
                            <input wire:model="razorpayKey" type="text" placeholder="rzp_live_..." class="w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white focus:border-indigo-500">
                            @error('razorpayKey') <span class="text-xs text-rose-400">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-1.5 col-span-2 sm:col-span-1">
                            <label class="text-xs font-semibold text-gray-400">Razorpay Secret Key</label>
                            <input wire:model="razorpaySecret" type="password" placeholder="••••••••••••••••" class="w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white focus:border-indigo-500">
                            @error('razorpaySecret') <span class="text-xs text-rose-400">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right 1 column: Branding, Logo and Toggle switches -->
            <div class="space-y-6">
                <!-- Branding logo upload -->
                <div class="bg-[#0e1322] border border-gray-800 rounded-2xl p-6 shadow-lg space-y-4">
                    <h3 class="text-base font-semibold text-white">Brand Logo</h3>
                    
                    <div class="flex flex-col items-center justify-center p-4 bg-gray-900 border border-dashed border-gray-800 rounded-xl space-y-3">
                        @if ($appLogoFile)
                            <img src="{{ $appLogoFile->temporaryUrl() }}" class="h-16 w-auto object-contain">
                        @elseif ($currentLogo)
                            <img src="{{ asset('storage/' . $currentLogo) }}" class="h-16 w-auto object-contain">
                        @else
                            <div class="h-16 w-16 rounded-xl bg-gray-800 flex items-center justify-center font-bold text-gray-400 text-xs">
                                No Logo
                            </div>
                        @endif

                        <label class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-xs font-semibold text-white cursor-pointer transition">
                            Choose File
                            <input type="file" wire:model="appLogoFile" class="hidden">
                        </label>
                        <span class="text-[10px] text-gray-500">PNG, JPG up to 1MB</span>
                        @error('appLogoFile') <span class="text-xs text-rose-400">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- System Control switches -->
                <div class="bg-[#0e1322] border border-gray-800 rounded-2xl p-6 shadow-lg space-y-4">
                    <h3 class="text-base font-semibold text-white">System Flags</h3>
                    
                    <div class="flex items-center justify-between p-3 bg-gray-900 rounded-xl border border-gray-850">
                        <div>
                            <span class="text-xs font-semibold text-white block">Maintenance Mode</span>
                            <span class="text-[10px] text-gray-500 block leading-tight">Restrict non-admin access</span>
                        </div>
                        <button type="button" wire:click="$toggle('maintenanceMode')" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none {{ $maintenanceMode ? 'bg-rose-600' : 'bg-gray-800' }}">
                            <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ $maintenanceMode ? 'translate-x-5' : 'translate-x-0' }}"></span>
                        </button>
                    </div>
                </div>

                <!-- Submit bar -->
                <div class="bg-[#0e1322] border border-gray-800 rounded-2xl p-4 shadow-lg flex justify-end">
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-indigo-600 text-white font-semibold text-sm hover:bg-indigo-500 shadow-md shadow-indigo-600/20 transition">
                        Save Configuration
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
