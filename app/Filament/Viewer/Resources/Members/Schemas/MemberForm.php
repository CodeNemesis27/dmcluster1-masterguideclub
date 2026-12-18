<?php

namespace App\Filament\Viewer\Resources\Members\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class MemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('church_id')
                    ->relationship('church', 'name')
                    ->required(),
                TextInput::make('official_photo'),
                TextInput::make('first_name')
                    ->required(),
                TextInput::make('middle_name')
                    ->required(),
                TextInput::make('last_name')
                    ->required(),
                DatePicker::make('date_of_birth')
                    ->required(),
                Select::make('gender')
                    ->options(['Male' => 'Male', 'Female' => 'Female'])
                    ->required(),
                Textarea::make('address')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('phone_no')
                    ->tel()
                    ->required(),
                Select::make('position')
                    ->options([
            'President' => 'President',
            'Club Director' => 'Club director',
            'Treasurer' => 'Treasurer',
            'Secretary' => 'Secretary',
        ])
                    ->required(),
                DatePicker::make('date_invested')
                    ->required(),
                Select::make('status')
                    ->options(['Active' => 'Active', 'Inactive' => 'Inactive'])
                    ->required(),
                TextInput::make('profile_document'),
            ]);
    }
}
