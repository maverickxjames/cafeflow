<?php

namespace App\Filament\Resources\Payments\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Payment Information')
                    ->schema([
                        Select::make('restaurant_id')
                            ->relationship('restaurant', 'name')
                            ->disabled(),
                        Select::make('order_id')
                            ->relationship('order', 'order_number')
                            ->disabled(),
                        Select::make('customer_id')
                            ->relationship('customer', 'name')
                            ->disabled(),
                        TextInput::make('amount')
                            ->numeric()
                            ->prefix('₹')
                            ->disabled(),
                        TextInput::make('method')
                            ->disabled(),
                        TextInput::make('status')
                            ->disabled(),
                    ])->columns(3),

                Section::make('Gateway Details')
                    ->schema([
                        TextInput::make('razorpay_order_id')
                            ->label('Razorpay Order ID')
                            ->disabled(),
                        TextInput::make('razorpay_payment_id')
                            ->label('Razorpay Payment ID')
                            ->disabled(),
                        TextInput::make('razorpay_signature')
                            ->label('Razorpay Signature')
                            ->disabled(),
                    ])->columns(3),

                Section::make('Dates & Logs')
                    ->schema([
                        DateTimePicker::make('paid_at')
                            ->disabled(),
                        DateTimePicker::make('refunded_at')
                            ->disabled(),
                        KeyValue::make('metadata')
                            ->disabled()
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }
}
