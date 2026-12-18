<?php

namespace App\Filament\Resources\Members\Schemas;

use App\Enums\MemberStatus;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('official_photo')
                    ->label('Official photo')
                    ->image()
                    ->avatar()
                    ->imageEditor()
                    ->disk('r2')
                    ->directory('members')
                    ->visibility('public')
                    ->maxSize(2048) // KB. Raise it only together with PHP's upload_max_filesize.
                    ->columnSpanFull(),

                TextInput::make('first_name')
                    ->label('First name')
                    ->placeholder('Enter first name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('middle_name')
                    ->label('Middle name')
                    ->placeholder('Enter middle name'),

                TextInput::make('last_name')
                    ->label('Last name')
                    ->placeholder('Enter last name')
                    ->required()
                    ->maxLength(255),

                Select::make('gender')
                    ->options(['Male' => 'Male', 'Female' => 'Female'])
                    ->required(),

                TextInput::make('phone_no')
                    ->tel()
                    ->placeholder('Enter phone no.')
                    ->label('Phone no.')
                    ->required(),

                Select::make('position')
                    ->required()
                    ->options([
                        'President' => 'President',
                        'Club Director' => 'Club Director',
                        'Treasurer' => 'Treasurer',
                        'Secretary' => 'Secretary',
                    ]),

                Select::make('church_id')
                    ->label('Church')
                    ->relationship('church', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                DatePicker::make('date_of_birth')
                    ->label('Date of birth')
                    ->required()
                    ->native(false)
                    ->placeholder('Select date')
                    ->displayFormat('F j, Y')
                    ->maxDate(now()),

                DatePicker::make('date_invested')
                    ->label('Date invested')
                    ->placeholder('Select date')
                    ->required()
                    ->native(false)
                    ->displayFormat('F j, Y'),

                ToggleButtons::make('status')
                    ->options(MemberStatus::options())
                    ->colors([
                        MemberStatus::Active->value => 'success',
                        MemberStatus::Inactive->value => 'danger',
                    ])
                    ->default(MemberStatus::Active->value)
                    ->inline()
                    ->required(),

                Textarea::make('address')
                    ->required()
                    ->placeholder('Enter complete address')
                    ->rows(3)
                    ->maxLength(1000)
                    ->columnSpanFull(),

                FileUpload::make('profile_document')
                    ->label('Profile document (PDF)')
                    // ->disk(config('filesystems.member_documents'))
                    ->disk('r2')
                    ->directory('member-documents')
                    ->visibility('private')
                    ->helperText('Attach here the PDF file of the member\'s complete profile')
                    ->acceptedFileTypes(['application/pdf'])
                    ->maxSize(10240),

            ])->columns(1);
    }
}
