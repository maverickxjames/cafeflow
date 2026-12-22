<?php

namespace App\Filament\Resources\Restaurants\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RestaurantForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Basic Details')
                    ->schema([
                        TextInput::make('name')
                            ->required(),
                        TextInput::make('slug')
                            ->required(),
                        TextInput::make('logo')
                            ->default(null),
                        Textarea::make('description')
                            ->default(null)
                            ->columnSpanFull(),
                        Textarea::make('address')
                            ->default(null)
                            ->columnSpanFull(),
                        TextInput::make('phone')
                            ->tel()
                            ->default(null),
                        TextInput::make('email')
                            ->label('Email address')
                            ->email()
                            ->default(null),
                    ])->columns(2),

                Section::make('System & Regional Settings')
                    ->schema([
                        TextInput::make('currency')
                            ->required()
                            ->default('INR'),
                        TextInput::make('timezone')
                            ->required()
                            ->default('Asia/Kolkata'),
                        TextInput::make('tax_percentage')
                            ->required()
                            ->numeric()
                            ->default(5.0),
                        TextInput::make('service_charge_percentage')
                            ->required()
                            ->numeric()
                            ->default(0.0),
                        Toggle::make('is_active')
                            ->required(),
                        Textarea::make('settings')
                            ->default(null)
                            ->columnSpanFull(),
                        Textarea::make('operating_hours')
                            ->default(null)
                            ->columnSpanFull(),
                    ])->columns(2),

                Section::make('Onboarding & Compliance (KYC)')
                    ->description('Verification status and regulatory documents')
                    ->schema([
                        Select::make('status')
                            ->options([
                                'pending' => 'Pending Approval',
                                'approved' => 'Approved',
                                'rejected' => 'Rejected',
                            ])
                            ->required()
                            ->default('pending'),
                        TextInput::make('food_license_number')
                            ->label('FSSAI Food License')
                            ->default(null),
                        FileUpload::make('food_license_document')
                            ->label('Food License Document')
                            ->disk('public')
                            ->directory('onboarding')
                            ->preserveFilenames()
                            ->openable()
                            ->downloadable()
                            ->default(null),
                        TextInput::make('gst_number')
                            ->label('GST Number')
                            ->default(null),
                        Textarea::make('onboarding_notes')
                            ->label('Onboarding Rejection Notes / Comments')
                            ->columnSpanFull()
                            ->placeholder('Provide a reason for rejection here if applicable...')
                            ->default(null),
                    ])->columns(2),
            ]);
    }
}
