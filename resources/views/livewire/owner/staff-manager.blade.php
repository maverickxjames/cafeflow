<div class="space-y-6 pb-12">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Staff Management</h1>
            <p class="mt-1 text-sm text-gray-500">Manage your restaurant team — assign roles, toggle availability, and keep your operations running smoothly.</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Total Staff -->
        <div class="bg-white overflow-hidden shadow-sm border border-gray-100 rounded-xl">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-orange-50 rounded-md p-3">
                        <svg class="h-6 w-6 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Staff</dt>
                            <dd class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Waiters -->
        <div class="bg-white overflow-hidden shadow-sm border border-gray-100 rounded-xl">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-blue-50 rounded-md p-3">
                        <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Active Waiters</dt>
                            <dd class="text-2xl font-bold text-gray-900">{{ $stats['active_waiters'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kitchen Staff -->
        <div class="bg-white overflow-hidden shadow-sm border border-gray-100 rounded-xl">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-amber-50 rounded-md p-3">
                        <svg class="h-6 w-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Kitchen Staff</dt>
                            <dd class="text-2xl font-bold text-gray-900">{{ $stats['kitchen_staff'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Managers & Cashiers -->
        <div class="bg-white overflow-hidden shadow-sm border border-gray-100 rounded-xl">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-purple-50 rounded-md p-3">
                        <svg class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Managers & Cashiers</dt>
                            <dd class="text-2xl font-bold text-gray-900">{{ $stats['managers_cashiers'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters & Actions Bar -->
    <div class="bg-white shadow-sm border border-gray-100 rounded-xl p-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 flex-1">
                <!-- Search -->
                <div class="relative flex-1 max-w-md">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search by name or email..." class="block w-full pl-10 pr-3 py-2.5 border-gray-200 rounded-xl text-sm focus:ring-orange-500 focus:border-orange-500">
                </div>

                <!-- Role Filter -->
                <select wire:model.live="roleFilter" class="rounded-xl border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm focus:border-orange-500 focus:ring-orange-500">
                    <option value="all">All Roles</option>
                    <option value="waiter">Waiters</option>
                    <option value="cashier">Cashiers</option>
                    <option value="manager">Managers</option>
                    <option value="kitchen_staff">Kitchen Staff</option>
                </select>
            </div>

            <!-- Add Staff Button -->
            <button wire:click="$set('showAddModal', true)" class="inline-flex items-center justify-center px-4 py-2.5 border border-transparent shadow-sm text-sm font-medium rounded-xl text-white bg-orange-600 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 cursor-pointer transition-all">
                <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Add Staff
            </button>
        </div>
    </div>

    <!-- Staff Table -->
    <div class="bg-white shadow-sm border border-gray-200 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Joined</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($staffList as $staff)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <!-- Name -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10 rounded-full bg-gradient-to-br from-orange-400 to-orange-600 flex items-center justify-center">
                                    <span class="text-sm font-bold text-white">{{ strtoupper(substr($staff->name, 0, 1)) }}</span>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-semibold text-gray-900">{{ $staff->name }}</div>
                                </div>
                            </div>
                        </td>

                        <!-- Email -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-600">{{ $staff->email }}</div>
                        </td>

                        <!-- Role Badge -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php $role = $staff->pivot->role; @endphp
                            <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-bold rounded-full
                                {{ $role === 'waiter' ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $role === 'cashier' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $role === 'kitchen_staff' ? 'bg-orange-100 text-orange-800' : '' }}
                                {{ $role === 'manager' ? 'bg-purple-100 text-purple-800' : '' }}
                            ">
                                {{ str_replace('_', ' ', ucfirst($role)) }}
                            </span>
                        </td>

                        <!-- Status Toggle -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <button wire:click="toggleActive({{ $staff->id }})" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 {{ $staff->pivot->is_active ? 'bg-orange-500' : 'bg-gray-200' }}" role="switch" aria-checked="{{ $staff->pivot->is_active ? 'true' : 'false' }}">
                                <span class="sr-only">Toggle active status</span>
                                <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ $staff->pivot->is_active ? 'translate-x-5' : 'translate-x-0' }}"></span>
                            </button>
                            <span class="ml-2 text-xs font-semibold {{ $staff->pivot->is_active ? 'text-green-600' : 'text-gray-400' }}">
                                {{ $staff->pivot->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>

                        <!-- Joined Date -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $staff->pivot->created_at ? \Carbon\Carbon::parse($staff->pivot->created_at)->format('M d, Y') : $staff->created_at->format('M d, Y') }}
                        </td>

                        <!-- Actions -->
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex items-center justify-end gap-2">
                                <!-- Edit -->
                                <button wire:click="openEditModal({{ $staff->id }})" class="p-2 hover:bg-gray-100 rounded-lg text-gray-500 hover:text-orange-600 transition-colors cursor-pointer" title="Edit staff member">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>

                                <!-- Remove -->
                                <button wire:confirm="Are you sure you want to remove this staff member from your restaurant?" wire:click="removeStaff({{ $staff->id }})" class="p-2 hover:bg-red-50 rounded-lg text-gray-500 hover:text-red-600 transition-colors cursor-pointer" title="Remove staff member">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <svg class="mx-auto h-16 w-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <h3 class="mt-4 text-lg font-bold text-gray-900">No staff members found</h3>
                            <p class="mt-2 text-sm text-gray-500 max-w-sm mx-auto">
                                @if($search || $roleFilter !== 'all')
                                    No staff members match your current filters. Try adjusting your search or role filter.
                                @else
                                    Get started by adding your first team member — waiters, cashiers, kitchen staff, or managers.
                                @endif
                            </p>
                            @if(!$search && $roleFilter === 'all')
                            <div class="mt-6">
                                <button wire:click="$set('showAddModal', true)" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-xl text-white bg-orange-600 hover:bg-orange-700 cursor-pointer">
                                    <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    Add Your First Staff Member
                                </button>
                            </div>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Staff Modal -->
    @if($showAddModal)
    <div style="position:fixed;top:0;left:0;right:0;bottom:0;z-index:9999;display:flex;align-items:center;justify-content:center;">
        <div wire:click="$set('showAddModal', false)" style="position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);"></div>

        <div style="position:relative;z-index:10000;width:100%;max-width:480px;max-height:90vh;overflow-y:auto;margin:1rem;" class="bg-white rounded-2xl shadow-2xl">
            <div class="p-6">
                <!-- Modal Title -->
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-black text-gray-900">Add New Staff Member</h3>
                    <button wire:click="$set('showAddModal', false)" class="text-gray-400 hover:text-gray-600 cursor-pointer">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Form -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Full Name *</label>
                        <input type="text" wire:model="name" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm" placeholder="e.g. John Doe">
                        @error('name') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700">Email Address *</label>
                        <input type="email" wire:model="email" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm" placeholder="e.g. john@example.com">
                        @error('email') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700">Password *</label>
                        <input type="password" wire:model="password" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm" placeholder="Minimum 6 characters">
                        @error('password') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700">Role *</label>
                        <select wire:model="selectedRole" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
                            <option value="waiter">Waiter</option>
                            <option value="cashier">Cashier</option>
                            <option value="manager">Manager</option>
                            <option value="kitchen_staff">Kitchen Staff</option>
                        </select>
                        @error('selectedRole') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="bg-gray-50 px-6 py-4 flex flex-row-reverse gap-3 rounded-b-2xl">
                <button wire:click="addStaff" class="inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2 bg-orange-600 text-sm font-bold text-white hover:bg-orange-700 cursor-pointer">
                    Add Staff Member
                </button>
                <button wire:click="$set('showAddModal', false)" class="inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 cursor-pointer">
                    Cancel
                </button>
            </div>
        </div>
    </div>
    @endif

    <!-- Edit Staff Modal -->
    @if($showEditModal)
    <div style="position:fixed;top:0;left:0;right:0;bottom:0;z-index:9999;display:flex;align-items:center;justify-content:center;">
        <div wire:click="$set('showEditModal', false)" style="position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);"></div>

        <div style="position:relative;z-index:10000;width:100%;max-width:480px;max-height:90vh;overflow-y:auto;margin:1rem;" class="bg-white rounded-2xl shadow-2xl">
            <div class="p-6">
                <!-- Modal Title -->
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-black text-gray-900">Edit Staff Member</h3>
                    <button wire:click="$set('showEditModal', false)" class="text-gray-400 hover:text-gray-600 cursor-pointer">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Form -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Full Name *</label>
                        <input type="text" wire:model="editName" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
                        @error('editName') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700">Email Address *</label>
                        <input type="email" wire:model="editEmail" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
                        @error('editEmail') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700">New Password <span class="text-gray-400 font-normal">(Optional)</span></label>
                        <input type="password" wire:model="editPassword" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm" placeholder="Leave blank to keep current password">
                        @error('editPassword') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700">Role *</label>
                        <select wire:model="editRole" class="mt-1 block w-full border-gray-300 rounded-xl shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
                            <option value="waiter">Waiter</option>
                            <option value="cashier">Cashier</option>
                            <option value="manager">Manager</option>
                            <option value="kitchen_staff">Kitchen Staff</option>
                        </select>
                        @error('editRole') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="bg-gray-50 px-6 py-4 flex flex-row-reverse gap-3 rounded-b-2xl">
                <button wire:click="updateStaff" class="inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2 bg-orange-600 text-sm font-bold text-white hover:bg-orange-700 cursor-pointer">
                    Save Changes
                </button>
                <button wire:click="$set('showEditModal', false)" class="inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 cursor-pointer">
                    Cancel
                </button>
            </div>
        </div>
    </div>
    @endif
</div>
