<?php

namespace App\Filament\Resources\Members\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Schema;

class MemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('official_photo')
                    ->avatar(),
                Select::make('church_id')
                    ->relationship('church', 'name')
                    ->required(),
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
                    ->options(['President' => 'President'])
                    ->required(),
                DatePicker::make('date_invested')
                    ->required(),
                ToggleButtons::make('status')
                    ->options([
                        'Active' => 'Active',
                        'Inactive' => 'Inactive'
                    ])
                    ->default('Active')
                    ->required()
                    ->inline(),
                FileUpload::make('profile_document')
                    ->label('Profile document (PDF)')
                    ->disk(config('filesystems.member_documents'))
                    ->directory('member-documents')
                    ->visibility('private')
                    ->acceptedFileTypes(['application/pdf'])
                    ->maxSize(10240),
            ])
            ->columns(1);
    }
}
