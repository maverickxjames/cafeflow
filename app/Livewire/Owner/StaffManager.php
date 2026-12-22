<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

#[Layout('layouts.owner')]
#[Title('Staff Management')]
class StaffManager extends Component
{
    // Modal visibility
    public $showAddModal = false;
    public $showEditModal = false;

    // Add staff form
    public $name = '';
    public $email = '';
    public $password = '';
    public $selectedRole = 'waiter';

    // Edit staff form
    public $editingUserId = null;
    public $editName = '';
    public $editEmail = '';
    public $editRole = 'waiter';
    public $editPassword = '';

    // Filters
    public $search = '';
    public $roleFilter = 'all';

    public function addStaff()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:6',
            'selectedRole' => 'required|in:waiter,cashier,manager,kitchen_staff',
        ]);

        $restaurant = auth()->user()->currentRestaurant();

        // Check if user with this email already exists
        $user = User::where('email', $this->email)->first();

        if ($user) {
            // Check if already attached to this restaurant
            if ($restaurant->users()->where('users.id', $user->id)->exists()) {
                $this->addError('email', 'This user is already part of your restaurant.');
                return;
            }
        } else {
            // Create new user
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => $this->password, // Auto-hashed via cast
            ]);
        }

        // Assign Spatie role
        $user->syncRoles([$this->selectedRole]);

        // Attach to restaurant pivot
        $restaurant->users()->attach($user->id, [
            'role' => $this->selectedRole,
            'is_active' => true,
            'is_primary' => false,
        ]);

        $this->reset(['name', 'email', 'password', 'selectedRole', 'showAddModal']);
        $this->selectedRole = 'waiter';
        $this->dispatch('notify', message: 'Staff member added successfully!');
    }

    public function openEditModal($userId)
    {
        $restaurant = auth()->user()->currentRestaurant();
        $user = $restaurant->users()->where('users.id', $userId)->first();

        if (!$user) return;

        $this->editingUserId = $user->id;
        $this->editName = $user->name;
        $this->editEmail = $user->email;
        $this->editRole = $user->pivot->role;
        $this->editPassword = '';
        $this->showEditModal = true;
    }

    public function updateStaff()
    {
        $this->validate([
            'editName' => 'required|string|max:255',
            'editEmail' => 'required|email|max:255',
            'editRole' => 'required|in:waiter,cashier,manager,kitchen_staff',
            'editPassword' => 'nullable|string|min:6',
        ]);

        $user = User::findOrFail($this->editingUserId);
        $restaurant = auth()->user()->currentRestaurant();

        // Check email uniqueness (excluding current user)
        $emailExists = User::where('email', $this->editEmail)
            ->where('id', '!=', $user->id)
            ->exists();

        if ($emailExists) {
            $this->addError('editEmail', 'This email is already taken by another user.');
            return;
        }

        $user->update([
            'name' => $this->editName,
            'email' => $this->editEmail,
        ]);

        if (!empty($this->editPassword)) {
            $user->update(['password' => $this->editPassword]); // Auto-hashed via cast
        }

        // Sync Spatie role
        $user->syncRoles([$this->editRole]);

        // Update pivot role
        $restaurant->users()->updateExistingPivot($user->id, [
            'role' => $this->editRole,
        ]);

        $this->reset(['editingUserId', 'editName', 'editEmail', 'editRole', 'editPassword', 'showEditModal']);
        $this->dispatch('notify', message: 'Staff member updated successfully!');
    }

    public function toggleActive($userId)
    {
        $restaurant = auth()->user()->currentRestaurant();
        $user = $restaurant->users()->where('users.id', $userId)->first();

        if (!$user) return;

        $restaurant->users()->updateExistingPivot($userId, [
            'is_active' => !$user->pivot->is_active,
        ]);
    }

    public function removeStaff($userId)
    {
        $restaurant = auth()->user()->currentRestaurant();
        $restaurant->users()->detach($userId);
        $this->dispatch('notify', message: 'Staff member removed from restaurant.');
    }

    public function render()
    {
        $restaurant = auth()->user()->currentRestaurant();

        $query = $restaurant->users()
            ->wherePivotNotIn('role', ['owner', 'restaurant_owner']);

        // Apply search filter
        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            });
        }

        // Apply role filter
        if ($this->roleFilter !== 'all') {
            $query->wherePivot('role', $this->roleFilter);
        }

        $staffList = $query->get();

        // Calculate stats from unfiltered staff
        $allStaff = $restaurant->users()
            ->wherePivotNotIn('role', ['owner', 'restaurant_owner'])
            ->get();

        $stats = [
            'total' => $allStaff->count(),
            'active_waiters' => $allStaff->where('pivot.role', 'waiter')->where('pivot.is_active', true)->count(),
            'kitchen_staff' => $allStaff->where('pivot.role', 'kitchen_staff')->where('pivot.is_active', true)->count(),
            'managers_cashiers' => $allStaff->whereIn('pivot.role', ['manager', 'cashier'])->where('pivot.is_active', true)->count(),
        ];

        return view('livewire.owner.staff-manager', [
            'staffList' => $staffList,
            'stats' => $stats,
        ]);
    }
}
