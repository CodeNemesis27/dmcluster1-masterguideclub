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
                Section::make('Name and photo')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('official_photo')
                            ->label('Official photo')
                            ->image()
                            ->avatar()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('members')
                            ->visibility('public')
                            ->maxSize(2048) // KB. Raise it only together with PHP's upload_max_filesize.
                            ->helperText('Optional. A square photo works best. Without one, the website shows the member\'s initials.')
                            ->columnSpanFull(),

                        TextInput::make('first_name')
                            ->label('First name')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('middle_name')
                            ->label('Middle name')
                            ->maxLength(255)
                            ->helperText('Optional. Not shown on the public website.'),

                        TextInput::make('last_name')
                            ->label('Last name')
                            ->required()
                            ->maxLength(255),

                        Select::make('gender')
                            ->options(['Male' => 'Male', 'Female' => 'Female'])
                            ->required(),

                        TextInput::make('phone_no')
                            ->tel()
                            ->required(),
                    ]),

                Section::make('Membership details')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('position')
                            ->required()
                            ->maxLength(255)
                            ->helperText('Position in the club, e.g. Club Director, Secretary, Treasurer.'),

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
                            ->displayFormat('F j, Y')
                            ->maxDate(now()),

                        DatePicker::make('date_invested')
                            ->label('Date invested')
                            ->required()
                            ->native(false)
                            ->displayFormat('F j, Y'),

                        ToggleButtons::make('status')
                            ->options(MemberStatus::options())
                            ->colors([
                                MemberStatus::Active->value => 'success',
                                MemberStatus::Inactive->value => 'gray',
                            ])
                            ->default(MemberStatus::Active->value)
                            ->inline()
                            ->required(),

                        Textarea::make('address')
                            ->required()
                            ->rows(3)
                            ->maxLength(1000)
                            ->columnSpanFull(),

                        FileUpload::make('profile_document')
                            ->label('Profile document (PDF)')
                            ->disk(config('filesystems.member_documents'))
                            ->directory('member-documents')
                            ->visibility('private')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(10240),

                    ]),
            ]);
    }
}
