<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Order Metadata')
                    ->schema([
                        TextInput::make('order_number')
                            ->label('Order Number')
                            ->disabled(),
                        TextInput::make('kot_number')
                            ->label('KOT Number')
                            ->disabled(),
                        Select::make('restaurant_id')
                            ->relationship('restaurant', 'name')
                            ->disabled(),
                        Select::make('table_id')
                            ->relationship('table', 'table_number')
                            ->label('Table')
                            ->disabled(),
                        Select::make('customer_id')
                            ->relationship('customer', 'name')
                            ->label('Customer')
                            ->disabled(),
                        Select::make('waiter_id')
                            ->relationship('waiter', 'name')
                            ->label('Waiter')
                            ->disabled(),
                        TextInput::make('status')
                            ->disabled(),
                    ])->columns(3),

                Section::make('Financials')
                    ->schema([
                        TextInput::make('subtotal')
                            ->numeric()
                            ->prefix('₹')
                            ->disabled(),
                        TextInput::make('tax')
                            ->numeric()
                            ->prefix('₹')
                            ->disabled(),
                        TextInput::make('service_charge')
                            ->numeric()
                            ->prefix('₹')
                            ->disabled(),
                        TextInput::make('discount')
                            ->numeric()
                            ->prefix('₹')
                            ->disabled(),
                        TextInput::make('total')
                            ->numeric()
                            ->prefix('₹')
                            ->disabled(),
                    ])->columns(3),

                Section::make('Items Ordered')
                    ->schema([
                        Repeater::make('items')
                            ->relationship('items')
                            ->schema([
                                TextInput::make('item_name')
                                    ->required(),
                                TextInput::make('quantity')
                                    ->numeric()
                                    ->required(),
                                TextInput::make('unit_price')
                                    ->numeric()
                                    ->prefix('₹')
                                    ->required(),
                                TextInput::make('total_price')
                                    ->numeric()
                                    ->prefix('₹')
                                    ->required(),
                                TextInput::make('status')
                                    ->required(),
                            ])
                            ->columns(5)
                            ->disabled()
                            ->dehydrated(false)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
