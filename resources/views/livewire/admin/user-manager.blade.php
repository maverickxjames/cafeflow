<div>
    @section('page-title', 'Staff & Users')

    <!-- Flash message -->
    @if (session()->has('message'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-between">
            <span>{{ session('message') }}</span>
            <button class="text-emerald-400 hover:text-white" onclick="this.parentElement.remove()">✕</button>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="mb-6 p-4 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-400 flex items-center justify-between">
            <span>{{ session('error') }}</span>
            <button class="text-rose-400 hover:text-white" onclick="this.parentElement.remove()">✕</button>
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
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search by name, email..." class="pl-10 w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white placeholder-gray-500 focus:border-indigo-500">
        </div>

        <!-- Add User button -->
        <button wire:click="openAddModal" class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold text-sm hover:bg-indigo-500 transition shadow-md shadow-indigo-600/10 flex items-center gap-2">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add New User
        </button>
    </div>

    <!-- Table -->
    <div class="bg-[#0e1322] border border-gray-800 rounded-2xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-800">
                <thead>
                    <tr class="bg-gray-900/50">
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">User Details</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Email Address</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Access Roles</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Assigned Restaurants</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider pr-6">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800/60">
                    @forelse($users as $user)
                        <tr class="hover:bg-white/[0.01] transition-all">
                            <!-- User details -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="h-9 w-9 rounded-full bg-gradient-to-tr from-indigo-500/10 to-purple-500/10 border border-gray-800 flex items-center justify-center font-bold text-indigo-400 text-sm uppercase">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-white">{{ $user->name }}</div>
                                        <div class="text-xs text-gray-500">ID: #{{ $user->id }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- Email -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                {{ $user->email }}
                            </td>

                            <!-- Roles -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex flex-wrap gap-1">
                                    @forelse($user->roles as $role)
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold border 
                                            @if($role->name === 'super_admin') bg-indigo-500/10 text-indigo-400 border-indigo-500/20 
                                            @elseif($role->name === 'restaurant_owner') bg-emerald-500/10 text-emerald-400 border-emerald-500/20
                                            @else bg-gray-500/10 text-gray-400 border-gray-500/20 @endif">
                                            {{ str_replace('_', ' ', ucfirst($role->name)) }}
                                        </span>
                                    @empty
                                        <span class="text-xs text-gray-500">No Role Assigned</span>
                                    @endforelse
                                </div>
                            </td>

                            <!-- Assigned Restaurants -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">
                                <div class="max-w-xs truncate" title="{{ $user->restaurants->pluck('name')->implode(', ') }}">
                                    {{ $user->restaurants->pluck('name')->implode(', ') ?: 'None' }}
                                </div>
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex justify-end gap-2">
                                    <button wire:click="openEditModal({{ $user->id }})" class="p-2 rounded-lg bg-gray-800 text-gray-300 hover:text-white transition" title="Edit">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </button>
                                    <button onclick="confirm('Are you sure you want to delete this user?') || event.stopImmediatePropagation()" wire:click="deleteUser({{ $user->id }})" class="p-2 rounded-lg bg-rose-500/10 text-rose-400 hover:bg-rose-500 hover:text-white transition" title="Delete">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500">No users found matching search.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-6 border-t border-gray-800">
            {{ $users->links() }}
        </div>
    </div>

    <!-- Edit User Modal -->
    <div x-data="{ open: @entangle('showEditModal') }" x-show="open" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto px-4" style="display: none;">
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="open = false"></div>
        
        <div class="bg-[#0e1424] border border-gray-800 rounded-2xl w-full max-w-md overflow-hidden shadow-2xl relative z-10" x-show="open" x-transition>
            <div class="px-6 py-4 border-b border-gray-800 flex items-center justify-between bg-gray-900/50">
                <h3 class="text-base font-semibold text-white">
                    {{ $isEditing ? 'Modify User Profile' : 'Register New User' }}
                </h3>
                <button @click="open = false" class="text-gray-400 hover:text-white">✕</button>
            </div>

            <form wire:submit.prevent="saveUser">
                <div class="p-6 space-y-4">
                    <!-- Full Name -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-semibold text-gray-400">Full Name</label>
                        <input wire:model="name" type="text" placeholder="John Doe" class="w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white focus:border-indigo-500">
                        @error('name') <span class="text-xs text-rose-400">{{ $message }}</span> @enderror
                    </div>

                    <!-- Email Address -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-semibold text-gray-400">Email Address</label>
                        <input wire:model="email" type="email" placeholder="john@example.com" class="w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white focus:border-indigo-500">
                        @error('email') <span class="text-xs text-rose-400">{{ $message }}</span> @enderror
                    </div>

                    <!-- Password -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-semibold text-gray-400">
                            {{ $isEditing ? 'Change Password (Leave blank to keep current)' : 'Password' }}
                        </label>
                        <input wire:model="password" type="password" placeholder="••••••••" class="w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white focus:border-indigo-500">
                        @error('password') <span class="text-xs text-rose-400">{{ $message }}</span> @enderror
                    </div>

                    <!-- Spatie Role -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-semibold text-gray-400">Platform Access Role</label>
                        <select wire:model="role" class="w-full bg-gray-900 border-gray-800 rounded-xl text-sm text-white focus:border-indigo-500">
                            <option value="super_admin">Super Admin</option>
                            <option value="restaurant_owner">Restaurant Owner</option>
                            <option value="manager">Restaurant Manager</option>
                            <option value="kitchen_staff">Kitchen Staff</option>
                            <option value="waiter">Waiter</option>
                            <option value="cashier">Cashier</option>
                        </select>
                        @error('role') <span class="text-xs text-rose-400">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-gray-800 bg-gray-900/50 flex justify-end gap-2">
                    <button type="button" @click="open = false" class="px-4 py-2 text-sm font-semibold rounded-xl bg-gray-800 text-gray-300 hover:bg-gray-700 transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 text-sm font-semibold rounded-xl bg-indigo-600 text-white hover:bg-indigo-500 shadow-md shadow-indigo-600/10 transition">
                        {{ $isEditing ? 'Save Changes' : 'Create User' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
