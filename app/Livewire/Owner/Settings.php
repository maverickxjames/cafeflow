<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Illuminate\Support\Str;

#[Layout('layouts.owner')]
#[Title('Restaurant Settings')]
class Settings extends Component
{
    use WithFileUploads;

    // Form Properties
    public $name;
    public $phone;
    public $email;
    public $description;
    public $address;
    public $tax_percentage;
    public $service_charge_percentage;
    public $logo;
    public $existingLogo;

    public function mount()
    {
        $restaurant = auth()->user()->currentRestaurant();
        
        if (!$restaurant) {
            abort(403, 'Unauthorized.');
        }

        $this->name = $restaurant->name;
        $this->phone = $restaurant->phone;
        $this->email = $restaurant->email;
        $this->description = $restaurant->description;
        $this->address = $restaurant->address;
        $this->tax_percentage = $restaurant->tax_percentage;
        $this->service_charge_percentage = $restaurant->service_charge_percentage;
        $this->existingLogo = $restaurant->logo;
    }

    public function save()
    {
        $restaurant = auth()->user()->currentRestaurant();

        if (!$restaurant) {
            abort(403, 'Unauthorized.');
        }

        $this->validate([
            'name' => 'required|string|min:3|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'description' => 'nullable|string|max:1000',
            'address' => 'required|string|max:500',
            'tax_percentage' => 'required|numeric|min:0|max:100',
            'service_charge_percentage' => 'required|numeric|min:0|max:100',
            'logo' => 'nullable|image|max:1024', // 1MB Max logo
        ]);

        $data = [
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'description' => $this->description,
            'address' => $this->address,
            'tax_percentage' => $this->tax_percentage,
            'service_charge_percentage' => $this->service_charge_percentage,
        ];

        if ($this->logo) {
            $data['logo'] = $this->logo->store('restaurant_logos', 'public');
            $this->existingLogo = $data['logo'];
        }

        $restaurant->update($data);

        $this->dispatch('notify', message: 'Restaurant settings updated successfully!');
    }

    public function render()
    {
        return view('livewire.owner.settings');
    }
}
