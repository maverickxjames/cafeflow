<?php

namespace App\Filament\Resources\Restaurants\Tables;

use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Filters\SelectFilter;
use Filament\Notifications\Notification;
use Filament\Forms\Components\Textarea;

class RestaurantsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('slug')
                    ->searchable(),
                TextColumn::make('phone')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'approved' => 'success',
                        'pending' => 'warning',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->searchable()
                    ->sortable(),
                TextColumn::make('food_license_number')
                    ->label('FSSAI License')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('is_active')
                    ->label('Active Status')
                    ->boolean()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending Approval',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => $record->status === 'pending')
                    ->action(function ($record) {
                        $record->update([
                            'status' => 'approved',
                            'is_active' => true,
                        ]);

                        // Auto-subscribe to the free starter plan if no subscription exists
                        if (!$record->subscriptions()->exists()) {
                            $freePlan = \App\Models\Plan::where('slug', 'free')->first();
                            if ($freePlan) {
                                \App\Models\Subscription::create([
                                    'restaurant_id' => $record->id,
                                    'plan_id' => $freePlan->id,
                                    'status' => 'active',
                                    'starts_at' => now(),
                                    'ends_at' => null, // Lifetime/no expiry for starter free plan
                                ]);
                            }
                        }

                        Notification::make()
                            ->title('Application Approved')
                            ->body("{$record->name} is now approved and activated on Starter Plan.")
                            ->success()
                            ->send();
                    }),
                Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn ($record) => $record->status === 'pending')
                    ->form([
                        Textarea::make('onboarding_notes')
                            ->label('Reason for Rejection')
                            ->required()
                            ->placeholder('Specify why this application is being rejected...'),
                    ])
                    ->action(function ($record, array $data) {
                        $record->update([
                            'status' => 'rejected',
                            'is_active' => false,
                            'onboarding_notes' => $data['onboarding_notes'],
                        ]);
                        Notification::make()
                            ->title('Application Rejected')
                            ->body("{$record->name} onboarding has been rejected.")
                            ->danger()
                            ->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
