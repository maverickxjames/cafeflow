<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Pages\Page;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

class ManageSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static \UnitEnum|string|null $navigationGroup = 'System';
    protected static ?string $navigationLabel = 'System Settings';
    protected static ?string $title = 'System Settings';
    protected string $view = 'filament.pages.manage-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'app_name' => Setting::get('app_name', 'Restogic'),
            'app_logo' => Setting::get('app_logo'),
            'razorpay_mode' => Setting::get('razorpay_mode', 'test'),
            'razorpay_test_key' => Setting::get('razorpay_test_key'),
            'razorpay_test_secret' => Setting::get('razorpay_test_secret'),
            'razorpay_live_key' => Setting::get('razorpay_live_key'),
            'razorpay_live_secret' => Setting::get('razorpay_live_secret'),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('General Branding')
                    ->description('Customize the application name and branding assets.')
                    ->schema([
                        TextInput::make('app_name')
                            ->label('Application Name')
                            ->required(),
                        FileUpload::make('app_logo')
                            ->label('Application Logo')
                            ->directory('app_logos')
                            ->image()
                            ->maxSize(1024),
                    ])->columns(2),

                Section::make('Razorpay Payment Gateway')
                    ->description('Configure credentials and environment mode for subscriptions.')
                    ->schema([
                        Select::make('razorpay_mode')
                            ->label('Payment Mode')
                            ->options([
                                'test' => 'Test Mode (Sandbox)',
                                'live' => 'Live Mode (Production)',
                            ])
                            ->required()
                            ->native(false),
                        
                        TextInput::make('razorpay_test_key')
                            ->label('Razorpay Test Key')
                            ->password()
                            ->revealable()
                            ->required(),
                        TextInput::make('razorpay_test_secret')
                            ->label('Razorpay Test Secret')
                            ->password()
                            ->revealable()
                            ->required(),

                        TextInput::make('razorpay_live_key')
                            ->label('Razorpay Live Key')
                            ->password()
                            ->revealable()
                            ->required(),
                        TextInput::make('razorpay_live_secret')
                            ->label('Razorpay Live Secret')
                            ->password()
                            ->revealable()
                            ->required(),
                    ])->columns(2),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Settings')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        Setting::set('app_name', $data['app_name']);
        Setting::set('app_logo', $data['app_logo']);
        Setting::set('razorpay_mode', $data['razorpay_mode']);
        Setting::set('razorpay_test_key', $data['razorpay_test_key']);
        Setting::set('razorpay_test_secret', $data['razorpay_test_secret']);
        Setting::set('razorpay_live_key', $data['razorpay_live_key']);
        Setting::set('razorpay_live_secret', $data['razorpay_live_secret']);

        Notification::make()
            ->title('Settings Saved')
            ->body('System configuration updated successfully.')
            ->success()
            ->send();
    }
}
