<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use App\Models\Setting;

#[Layout('layouts.admin')]
class SettingsManager extends Component
{
    use WithFileUploads;

    public string $appName = '';
    public string $supportEmail = '';
    public string $supportPhone = '';
    public string $defaultCurrency = 'INR';
    public string $defaultTimezone = 'Asia/Kolkata';
    public string $razorpayKey = '';
    public string $razorpaySecret = '';
    public bool $maintenanceMode = false;
    
    // Logo Upload
    public $appLogoFile;
    public ?string $currentLogo = null;

    public function mount()
    {
        $this->appName = Setting::get('app_name', 'Restogic');
        $this->supportEmail = Setting::get('support_email', 'support@restogic.com');
        $this->supportPhone = Setting::get('support_phone', '+91 99999 99999');
        $this->defaultCurrency = Setting::get('default_currency', 'INR');
        $this->defaultTimezone = Setting::get('default_timezone', 'Asia/Kolkata');
        $this->razorpayKey = Setting::get('razorpay_key', '');
        $this->razorpaySecret = Setting::get('razorpay_secret', '');
        $this->maintenanceMode = (bool) Setting::get('maintenance_mode', false);
        $this->currentLogo = Setting::get('app_logo', null);
    }

    public function saveSettings()
    {
        $this->validate([
            'appName' => 'required|string|max:255',
            'supportEmail' => 'required|email|max:255',
            'supportPhone' => 'required|string|max:50',
            'defaultCurrency' => 'required|string|max:10',
            'defaultTimezone' => 'required|string|max:100',
            'razorpayKey' => 'nullable|string|max:255',
            'razorpaySecret' => 'nullable|string|max:255',
            'appLogoFile' => 'nullable|image|max:1024', // max 1MB
        ]);

        Setting::set('app_name', $this->appName);
        Setting::set('support_email', $this->supportEmail);
        Setting::set('support_phone', $this->supportPhone);
        Setting::set('default_currency', $this->defaultCurrency);
        Setting::set('default_timezone', $this->defaultTimezone);
        Setting::set('razorpay_key', $this->razorpayKey);
        Setting::set('razorpay_secret', $this->razorpaySecret);
        Setting::set('maintenance_mode', $this->maintenanceMode);

        if ($this->appLogoFile) {
            $path = $this->appLogoFile->store('logos', 'public');
            Setting::set('app_logo', $path);
            $this->currentLogo = $path;
        }

        session()->flash('message', 'Global settings updated successfully.');
    }

    public function render()
    {
        return view('livewire.admin.settings-manager');
    }
}
