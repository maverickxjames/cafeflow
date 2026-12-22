<div>
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Tables & QR Codes</h1>
            <p class="mt-1 text-sm text-gray-500">Configure your dining layout, download scannable customer QR codes, or override occupancy status manually.</p>
        </div>
        <button wire:click="openCreateModal" class="inline-flex items-center justify-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-xl text-white bg-orange-600 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 cursor-pointer transition-all">
            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            Add New Table
        </button>
    </div>

    <!-- Main Content Area -->
    @if($tables->isEmpty())
        <!-- EMPTY STATE CARD -->
        <div class="bg-white border border-gray-200 rounded-2xl p-12 text-center shadow-sm">
            <svg class="mx-auto h-16 w-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
            </svg>
            <h3 class="mt-4 text-lg font-bold text-gray-900">No tables configured</h3>
            <p class="mt-2 text-sm text-gray-500 max-w-sm mx-auto">Configure your dining layout so customers can scan, browse, and place orders directly from their seats.</p>
            <div class="mt-6">
                <button wire:click="openCreateModal" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-xl text-white bg-orange-600 hover:bg-orange-700 cursor-pointer">
                    Add Your First Table
                </button>
            </div>
        </div>
    @else
        <!-- Grid List of Tables -->
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach($tables as $table)
                @php
                    $qrUrl = route('customer.qr-landing', ['restaurant_slug' => $restaurant->slug, 'table' => $table->id]);
                    // Using a free public QR code generator API for the demo
                    $qrImage = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($qrUrl);
                @endphp
                <div class="bg-white overflow-hidden shadow-sm border border-gray-200 rounded-xl flex flex-col text-center relative group transition-all duration-200 hover:shadow-md hover:border-gray-300">
                    
                    <!-- Quick Admin Controls overlay on Hover -->
                    <div class="absolute top-3 right-3 flex items-center gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity duration-200 z-20">
                        <button wire:click="editTable({{ $table->id }})" class="p-1.5 bg-white hover:bg-gray-100 border border-gray-200 text-gray-600 rounded-lg hover:text-orange-600 shadow-sm cursor-pointer transition-colors" title="Edit Table">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </button>
                        <button wire:confirm="Are you sure you want to delete Table {{ $table->table_number }}?" wire:click="deleteTable({{ $table->id }})" class="p-1.5 bg-white hover:bg-red-50 border border-gray-200 text-gray-600 rounded-lg hover:text-red-600 shadow-sm cursor-pointer transition-colors" title="Delete Table">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>

                    <div class="p-6 flex-1 flex flex-col items-center justify-center relative">
                        <!-- QR Code Wrapper -->
                        <div class="bg-gray-50 p-4 rounded-xl mb-4 border border-gray-100 relative group/qr shadow-inner">
                            <img src="{{ $qrImage }}" alt="QR for Table {{ $table->table_number }}" class="w-32 h-32 mx-auto rounded-lg">
                        </div>
                        
                        <h3 class="text-xl font-bold text-gray-900">{{ $table->name }}</h3>
                        <p class="text-xs font-semibold text-gray-400 mt-1 uppercase tracking-wider">Number: {{ $table->table_number }}</p>
                        <p class="text-sm font-medium text-gray-500 mt-1.5 flex items-center justify-center gap-1">
                            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 005.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            Seats {{ $table->capacity }}
                        </p>
                        
                        <!-- Manual Override Toggle Status Button -->
                        <button 
                            wire:click="toggleStatus({{ $table->id }})" 
                            class="mt-3 px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full cursor-pointer hover:ring-2 hover:ring-offset-1 transition-all {{ $table->status === 'available' ? 'bg-green-100 text-green-800 hover:ring-green-300' : ($table->status === 'occupied' ? 'bg-red-100 text-red-800 hover:ring-red-300' : ($table->status === 'reserved' ? 'bg-blue-100 text-blue-800 hover:ring-blue-300' : 'bg-gray-100 text-gray-800 hover:ring-gray-300')) }}"
                            title="Click to toggle status manually"
                        >
                            ● {{ ucfirst($table->status) }}
                        </button>
                    </div>

                    <!-- Card Actions Footer -->
                    <div class="px-5 py-3 bg-gray-50 border-t border-gray-100 flex items-center justify-between text-xs rounded-b-xl">
                        <a href="{{ $qrImage }}" download="Table-{{ $table->table_number }}-QR.png" target="_blank" class="text-orange-600 hover:text-orange-500 font-bold flex items-center gap-1 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            Download QR
                        </a>
                        
                        <button wire:confirm="Regenerating the QR code will invalidate any existing printed QR codes for Table {{ $table->table_number }}. Proceed?" wire:click="regenerateQr({{ $table->id }})" class="text-gray-500 hover:text-orange-600 font-bold flex items-center gap-1 cursor-pointer transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 8H17" />
                            </svg>
                            Regenerate
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- MODAL OVERLAY DIALOG -->
    @if($showModal)
    <div style="position:fixed;top:0;left:0;right:0;bottom:0;z-index:9999;display:flex;align-items:center;justify-content:center;">
        <div wire:click="closeModal" style="position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);"></div>
        
        <div style="position:relative;z-index:10000;width:100%;max-width:480px;max-height:90vh;overflow-y:auto;margin:1rem;" class="bg-white rounded-2xl shadow-2xl">
            <div class="p-6">
                <!-- Modal Title -->
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-black text-gray-900">
                        {{ $editingTable ? 'Edit Table Settings' : 'Add New Table' }}
                    </h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 cursor-pointer">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Form Controls -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Table Number / Identifier *</label>
                        <input type="text" wire:model="table_number" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm" placeholder="e.g. 12, T-4, VIP-1">
                        @error('table_number') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                        <p class="text-xs text-gray-400 mt-1">Unique within your restaurant. Maximum 20 characters.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700">Custom Table Label <span class="text-gray-400 font-normal">(Optional)</span></label>
                        <input type="text" wire:model="name" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm" placeholder="e.g. Window Side Booth, Main Hall Center">
                        @error('name') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Seating Capacity</label>
                            <input type="number" wire:model="capacity" min="1" max="50" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
                            @error('capacity') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Initial Status</label>
                            <select wire:model="status" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
                                <option value="available">Available</option>
                                <option value="occupied">Occupied</option>
                                <option value="reserved">Reserved</option>
                                <option value="inactive">Inactive</option>
                            </select>
                            @error('status') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Footer Actions -->
            <div class="bg-gray-50 px-6 py-4 flex flex-row-reverse gap-3 rounded-b-2xl">
                <button wire:click="save" class="inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2 bg-orange-600 text-sm font-bold text-white hover:bg-orange-700 cursor-pointer">
                    {{ $editingTable ? 'Save Changes' : 'Create Table' }}
                </button>
                <button wire:click="closeModal" class="inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 cursor-pointer">
                    Cancel
                </button>
            </div>
        </div>
    </div>
    @endif
</div>
