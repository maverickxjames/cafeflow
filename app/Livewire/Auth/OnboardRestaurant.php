<?php

namespace App\Livewire\Auth;

use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\Permission\Models\Role;
use Livewire\Attributes\Title;

#[Title('Partner with Restogic - Onboarding')]
class OnboardRestaurant extends Component
{
    use WithFileUploads;

    // Form Steps or Tab State
    public int $step = 1; // 1: Account Info, 2: Restaurant Details, 3: KYC & Document Upload, 4: Success

    // Owner Account Info
    public string $owner_name = '';
    public string $owner_email = '';
    public string $owner_password = '';

    // Restaurant Details
    public string $restaurant_name = '';
    public string $restaurant_slug = '';
    public string $restaurant_phone = '';
    public string $restaurant_email = '';
    public string $restaurant_address = '';

    // KYC Info
    public string $food_license_number = '';
    public $food_license_document; // file upload
    public string $gst_number = '';

    protected function rules()
    {
        if ($this->step === 1) {
            return [
                'owner_name' => 'required|string|max:255',
                'owner_email' => 'required|email|unique:users,email',
                'owner_password' => 'required|string|min:8',
            ];
        }

        if ($this->step === 2) {
            return [
                'restaurant_name' => 'required|string|max:255',
                'restaurant_slug' => 'required|string|max:255|unique:restaurants,slug',
                'restaurant_phone' => 'required|string|max:20',
                'restaurant_email' => 'required|email|unique:restaurants,email',
                'restaurant_address' => 'required|string|max:500',
            ];
        }

        return [
            'food_license_number' => 'required|string|max:100',
            'food_license_document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120', // Max 5MB
            'gst_number' => 'nullable|string|max:100',
        ];
    }

    public function updatedRestaurantName($value)
    {
        if (empty($this->restaurant_slug)) {
            $this->restaurant_slug = Str::slug($value);
        }
    }

    public function nextStep()
    {
        $this->validate();
        $this->step++;
    }

    public function prevStep()
    {
        if ($this->step > 1) {
            $this->step--;
        }
    }

    public function submit()
    {
        $this->validate();

        // 1. Save uploaded file
        $filePath = null;
        if ($this->food_license_document) {
            $fileName = 'license_' . time() . '.' . $this->food_license_document->getClientOriginalExtension();
            $filePath = $this->food_license_document->storeAs('onboarding', $fileName, 'public');
        }

        // 2. Create User Account
        $user = User::create([
            'name' => $this->owner_name,
            'email' => $this->owner_email,
            'password' => Hash::make($this->owner_password),
        ]);

        // Ensure role exists and assign
        $role = Role::firstOrCreate(['name' => 'restaurant_owner']);
        $user->assignRole($role);

        // 3. Create Restaurant
        $restaurant = Restaurant::create([
            'name' => $this->restaurant_name,
            'slug' => $this->restaurant_slug,
            'phone' => $this->restaurant_phone,
            'email' => $this->restaurant_email,
            'address' => $this->restaurant_address,
            'is_active' => false, // Inactive until approved
            'status' => 'pending',
            'food_license_number' => $this->food_license_number,
            'food_license_document' => $filePath,
            'gst_number' => $this->gst_number ?: null,
        ]);

        // 4. Link User and Restaurant
        $restaurant->users()->attach($user->id, ['is_primary' => true]);

        // Log the user in to make status updates viewable
        auth()->login($user);

        // 5. Success
        $this->step = 4;
    }

    public function render()
    {
        return view('livewire.auth.onboard-restaurant')
            ->layout('layouts.onboarding');
    }
}
