<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

#[Layout('layouts.admin')]
class UserManager extends Component
{
    use WithPagination;

    public string $search = '';
    
    // User Form State
    public ?int $userId = null;
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $role = 'restaurant_owner';

    // Modals
    public bool $showEditModal = false;
    public bool $isEditing = false;

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openAddModal()
    {
        $this->resetForm();
        $this->isEditing = false;
        $this->showEditModal = true;
    }

    public function openEditModal(int $id)
    {
        $this->resetForm();
        $user = User::findOrFail($id);
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->roles->first()?->name ?? 'restaurant_owner';
        
        $this->isEditing = true;
        $this->showEditModal = true;
    }

    public function closeEditModal()
    {
        $this->showEditModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->userId = null;
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->role = 'restaurant_owner';
        $this->resetValidation();
    }

    public function saveUser()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                $this->isEditing ? Rule::unique('users')->ignore($this->userId) : 'unique:users',
            ],
            'role' => 'required|string',
        ];

        if (!$this->isEditing) {
            $rules['password'] = 'required|string|min:6';
        } else {
            $rules['password'] = 'nullable|string|min:6';
        }

        $this->validate($rules);

        if ($this->isEditing) {
            $user = User::findOrFail($this->userId);
            $updateData = [
                'name' => $this->name,
                'email' => $this->email,
            ];

            if ($this->password) {
                $updateData['password'] = Hash::make($this->password);
            }

            $user->update($updateData);
            $user->syncRoles([$this->role]);

            session()->flash('message', "User '{$user->name}' updated successfully.");
        } else {
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
            ]);

            // Make sure the role exists in Spatie or create it
            $roleModel = Role::firstOrCreate(['name' => $this->role]);
            $user->assignRole($roleModel);

            session()->flash('message', "User '{$user->name}' created successfully.");
        }

        $this->closeEditModal();
    }

    public function deleteUser(int $id)
    {
        $user = User::findOrFail($id);
        
        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            session()->flash('error', "You cannot delete your own account.");
            return;
        }

        $user->delete();
        session()->flash('message', "User deleted successfully.");
    }

    public function render()
    {
        $query = User::with('roles', 'restaurants');

        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            });
        }

        $users = $query->latest()->paginate(10);

        return view('livewire.admin.user-manager', [
            'users' => $users,
        ]);
    }
}
