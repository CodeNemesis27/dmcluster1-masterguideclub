<?php

namespace App\Filament\Resources\Members\Tables;

use App\Enums\MemberPosition;
use App\Enums\MemberStatus;
use App\Models\Member;
use App\Services\MemberQrCode;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Illuminate\Support\Carbon;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class MembersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('official_photo')
                    ->label('')
                    ->disk(config('members.disk'))
                    ->visibility('private')
                    ->circular(),
                TextColumn::make('name')
                    ->weight(FontWeight::SemiBold)
                    ->searchable(query: function ($query, $search) {
                        $query->where(function ($q) use ($search) {
                            $q->where('first_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%");
                        });
                    }),
                TextColumn::make('church.name')
                    ->searchable(),
                TextColumn::make('date_of_birth')
                    ->date()
                    ->description(fn($record): ?string => $record->date_of_birth
                        ? Carbon::parse($record->date_of_birth)->age . ' years old'
                        : null),

                TextColumn::make('phone_no')
                    ->label('Phone no.')
                    ->searchable(),
                TextColumn::make('position')
                    ->badge(),
                TextColumn::make('date_invested')
                    ->date()
                    ->sortable(),
                TextColumn::make('status')
                    ->badge(),
                IconColumn::make('personal_data_sheet')
                    ->label('PDS')
                    ->boolean()
                    ->state(fn(Member $record): bool => filled($record->personal_data_sheet)),
                TextColumn::make('created_at')
                    ->dateTime('M d, Y')
                    ->description(fn(Member $record): string => $record->created_at
                        ? \Carbon\Carbon::parse($record->created_at)->diffForHumans()
                        : '')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime('M d, Y h:i A')
                    ->sortable()
                    ->description(fn(Member $record): string => $record->updated_at
                        ? \Carbon\Carbon::parse($record->updated_at)->diffForHumans()
                        : '')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime('M d, Y h:i A')
                    ->sortable()
                    ->description(fn(Member $record): string => $record->deleted_at
                        ? \Carbon\Carbon::parse($record->deleted_at)->diffForHumans()
                        : '')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('church')
                    ->relationship('church', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('position')
                    ->options(MemberPosition::class),
                SelectFilter::make('status')
                    ->options(MemberStatus::class),
                TrashedFilter::make(),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make()
                        ->slideOver()
                        ->modalWidth('md'),
                    DeleteAction::make()
                        ->modalHeading('Archive Member')
                        ->label('Archive')
                        ->modalDescription('This member will be archived. Are you sure you want to continue?')
                        ->modalSubmitActionLabel('Confirm'),
                    ForceDeleteAction::make(),
                    RestoreAction::make(),
                    Action::make('printQr')
                        ->label('Print QR')
                        ->icon(Heroicon::OutlinedQrCode)
                        ->color('gray')
                        ->disabled(fn(Member $record): bool => blank($record->personal_data_sheet))
                        ->tooltip(fn(Member $record): ?string => blank($record->personal_data_sheet)
                            ? 'Upload this member\'s personal data sheet first.'
                            : null)
                        ->action(function (Member $record) {
                            // Build the image first so any error shows up as a normal Filament error.
                            $png = app(MemberQrCode::class)->png($record);

                            return response()->streamDownload(
                                fn() => print($png),
                                "{$record->fileSlug()}-qr.png",
                                ['Content-Type' => 'image/png'],
                            );
                        }),
                ])
            ])
            ->toolbarActions([
                //
            ])
            ->defaultSort('created_at', 'desc');
    }
}
