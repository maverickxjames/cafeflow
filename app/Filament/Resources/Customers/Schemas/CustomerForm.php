<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Customer Info')
                    ->schema([
                        Select::make('restaurant_id')
                            ->relationship('restaurant', 'name')
                            ->required(),
                        TextInput::make('name')
                            ->required(),
                        TextInput::make('phone')
                            ->tel()
                            ->required(),
                        TextInput::make('email')
                            ->email(),
                    ])->columns(2),

                Section::make('Metrics & Loyalty')
                    ->schema([
                        TextInput::make('total_orders')
                            ->numeric()
                            ->default(0)
                            ->disabled(),
                        TextInput::make('total_spent')
                            ->numeric()
                            ->default(0.0)
                            ->prefix('₹')
                            ->disabled(),
                        TextInput::make('loyalty_points')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        TextInput::make('visit_count')
                            ->numeric()
                            ->default(0)
                            ->disabled(),
                    ])->columns(2),
            ]);
    }
}
