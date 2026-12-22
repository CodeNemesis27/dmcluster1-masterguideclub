<?php

namespace App\Filament\Resources\Churches\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ChurchesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('members_count')
                    ->counts('members')
                    ->alignCenter()
                    ->label('Overall members'),
                TextColumn::make('active_members_count')
                    ->counts([
                        'members as active_members_count' => fn(Builder $query) => $query->where('status', 'Active'),
                    ])
                    ->alignCenter()
                    ->label('Active members'),
                TextColumn::make('inactive_members_count')
                    ->counts([
                        'members as inactive_members_count' => fn(Builder $query) => $query->where('status', 'Inactive'),
                    ])
                    ->alignCenter()
                    ->label('Inactive members'),
                TextColumn::make('created_at')
                    ->dateTime('M d, Y h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime('M d, Y h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                // EditAction::make(),
            ])
            ->toolbarActions([
                //
            ]);
    }
}
