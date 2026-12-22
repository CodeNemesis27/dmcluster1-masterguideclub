<?php

namespace App\Filament\Resources\Members\Schemas;

use App\Models\Member;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;

class MemberInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                // Main column (2/3 width)
                Group::make()
                    ->columnSpan(2)
                    ->schema([
                        Section::make('Personal Information')
                            ->description('Basic details about the member.')
                            ->icon('heroicon-o-user')
                            ->columns(3)
                            ->schema([
                                TextEntry::make('first_name')
                                    ->weight(FontWeight::SemiBold),
                                TextEntry::make('middle_name')
                                    ->weight(FontWeight::SemiBold)
                                    ->placeholder('-'),
                                TextEntry::make('last_name')
                                    ->weight(FontWeight::SemiBold),
                                TextEntry::make('date_of_birth')
                                    ->date()
                                    ->weight(FontWeight::SemiBold),
                                TextEntry::make('gender')
                                    ->badge()
                                    ->weight(FontWeight::SemiBold),
                            ]),

                        Section::make('Contact Details')
                            ->description('How to reach the member.')
                            ->icon('heroicon-o-phone')
                            ->columns(2)
                            ->schema([
                                TextEntry::make('phone_no')
                                    ->label('Phone number')
                                    ->weight(FontWeight::SemiBold)
                                    ->icon('heroicon-o-device-phone-mobile')
                                    ->copyable(),
                                TextEntry::make('address')
                                    ->weight(FontWeight::SemiBold)
                                    ->icon('heroicon-o-map-pin')
                                    ->columnSpanFull(),
                            ]),

                        Section::make('Membership')
                            ->description('Church affiliation, role, and standing.')
                            ->icon('heroicon-o-building-library')
                            ->columns(2)
                            ->schema([
                                TextEntry::make('church.name')
                                    ->weight(FontWeight::SemiBold)
                                    ->label('Church'),
                                TextEntry::make('position')
                                    ->weight(FontWeight::SemiBold)
                                    ->badge(),
                                TextEntry::make('date_invested')
                                    ->weight(FontWeight::SemiBold)
                                    ->date(),
                                TextEntry::make('status')
                                    ->weight(FontWeight::SemiBold)
                                    ->badge(),
                            ]),
                    ]),

                // Sidebar (1/3 width)
                Group::make()
                    ->columnSpan(1)
                    ->schema([
                        Section::make('Photo')
                            ->description('Official photo of the member.')
                            ->icon('heroicon-o-photo')
                            ->schema([
                                ImageEntry::make('official_photo')
                                    ->hiddenLabel()
                                    ->alignCenter()
                                    ->circular()
                                    ->disk(config('members.disk'))
                                    ->imageSize(150)
                                    ->placeholder('-'),
                            ]),

                        Section::make('Record Information')
                            ->description('System timestamps for this record.')
                            ->icon('heroicon-o-clock')
                            ->schema([
                                TextEntry::make('created_at')
                                    ->dateTime()
                                    ->weight(FontWeight::SemiBold)
                                    ->placeholder('-'),
                                TextEntry::make('updated_at')
                                    ->dateTime()
                                    ->weight(FontWeight::SemiBold)
                                    ->placeholder('-'),
                                TextEntry::make('deleted_at')
                                    ->dateTime()
                                    ->weight(FontWeight::SemiBold)
                                    ->visible(fn(Member $record): bool => $record->trashed()),
                            ]),
                    ]),
            ]);
    }
}
