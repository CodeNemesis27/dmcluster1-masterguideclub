<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreAction;
use Filament\Notifications\Notification;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('avatar')
                    ->circular()
                    ->grow(false)
                    ->disk('public')
                    ->default(
                        fn($record) => 'https://ui-avatars.com/api/?size=128'
                            . '&name=' . urlencode($record->name) . '&background=000000&color=ffffff'
                    ),
                TextColumn::make('name')
                    ->weight(FontWeight::SemiBold)
                    ->searchable(),
                TextColumn::make('email')
                    ->icon(Heroicon::Envelope)
                    ->label('Email address')
                    ->searchable(),
                TextColumn::make('role')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Admin' => 'info',
                        'Viewer' => 'danger',
                    }),
                TextColumn::make('approvedBy.name')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('approved_at')
                    ->dateTime('M d, Y h:i A'),
                TextColumn::make('created_at')
                    ->label('Registered at')
                    ->dateTime('M d, Y h:i A')
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->dateTime('M d, Y h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->label('Archived at')
                    ->dateTime('M d, Y h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make()
            ])
            ->recordAction(null)
            ->recordUrl(null)
            ->recordActions([
                ActionGroup::make([
                    Action::make('approveUser')
                        ->label('Approve user')
                        ->modalDescription('Once approved, this user can be able to log in. Are you sure you want to continue?')
                        ->icon(Heroicon::OutlinedCheckCircle)
                        ->color('success')
                        ->requiresConfirmation()
                        ->visible(fn($record) => blank($record->approved_at))
                        ->action(function ($record) {
                            $record->update([
                                'approved_at' => now(),
                                'approved_by' => auth()->id(),
                            ]);

                            Notification::make()
                                ->success()
                                ->title('User approved!')
                                ->body('The user can now login and access the system')
                                ->send();
                        }),

                    Action::make('revokeAccess')
                        ->label('Revoke access')
                        ->icon(Heroicon::OutlinedArrowUturnLeft)
                        ->color('danger')
                        ->modalDescription('Once revoked, this user will no longer be able to log in. Are you sure you want to continue?')
                        ->requiresConfirmation()
                        ->visible(fn($record) => filled($record->approved_at) && ! $record->is(auth()->user()))
                        ->action(function ($record) {
                            $record->update([
                                'approved_at' => null,
                                'approved_by' => null,
                            ]);

                            Notification::make()
                                ->success()
                                ->title('Access revoked')
                                ->body('The user can no longer access the system')
                                ->send();
                        }),
                    DeleteAction::make()
                        ->label('Archive')
                        ->modalHeading('Archive User')
                        ->modalDescription('Once archived, this user will no longer be able to log in. Are you sure you want to continue?')
                        ->icon(Heroicon::OutlinedArchiveBoxArrowDown)
                        ->modalSubmitActionLabel('Confirm')
                        ->hidden(fn(User $record): bool => $record->role === 'Admin'),
                    RestoreAction::make()
                ])
            ])
            ->toolbarActions([
                //
            ])
            ->striped()
            ->defaultSort('created_at', 'desc');
    }
}
