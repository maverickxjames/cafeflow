<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.customer')]
#[Title('Login - Restogic')]
class Login extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = false;

    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            session()->regenerate();
            
            $user = auth()->user();
            
            if ($user->isSuperAdmin()) {
                return redirect()->intended('/admin');
            }
            
            if ($user->hasAnyRole(['restaurant_owner', 'manager', 'cashier'])) {
                return redirect()->intended(route('owner.dashboard'));
            }

            if ($user->hasRole('kitchen_staff')) {
                $restaurant = $user->currentRestaurant();
                if ($restaurant) {
                    return redirect()->intended(route('kitchen.dashboard', $restaurant->slug));
                }
                return redirect()->intended(route('owner.dashboard'));
            }

            if ($user->hasRole('waiter')) {
                return redirect()->intended(route('waiter.dashboard'));
            }
            
            return redirect()->intended('/');
        }

        $this->addError('email', 'The provided credentials do not match our records.');
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
