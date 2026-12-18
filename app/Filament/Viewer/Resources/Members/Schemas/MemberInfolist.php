<?php

namespace App\Filament\Viewer\Resources\Members\Schemas;

use App\Models\Member;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class MemberInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('church.name')
                    ->label('Church'),
                TextEntry::make('official_photo')
                    ->placeholder('-'),
                TextEntry::make('first_name'),
                TextEntry::make('middle_name'),
                TextEntry::make('last_name'),
                TextEntry::make('date_of_birth')
                    ->date(),
                TextEntry::make('gender')
                    ->badge(),
                TextEntry::make('address')
                    ->columnSpanFull(),
                TextEntry::make('phone_no'),
                TextEntry::make('position')
                    ->badge(),
                TextEntry::make('date_invested')
                    ->date(),
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('profile_document')
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (Member $record): bool => $record->trashed()),
            ]);
    }
}
