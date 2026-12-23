<?php

namespace App\Filament\Resources\Members\Pages;

use App\Filament\Resources\Members\MemberResource;
use App\Models\Member;
use App\Services\MembersPdfExport;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class ListMembers extends ListRecords
{
    protected static string $resource = MemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportMembers')
                ->label('Export members')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->action(function () {
                    // Same filters, search and sort order as the table on screen, but every page of results.
                    $members = $this->getTableQueryForExport()->with('church')->get();

                    if ($members->isEmpty()) {
                        Notification::make()
                            ->title('No members to export')
                            ->warning()
                            ->send();

                        return null;
                    }

                    $pdf = app(MembersPdfExport::class)->render($members);

                    return response()->streamDownload(
                        fn() => print($pdf),
                        'members-' . now()->format('Y-m-d') . '.pdf',
                        ['Content-Type' => 'application/pdf'],
                    );
                }),
            CreateAction::make()
                ->slideOver()
                ->modalWidth('md'),
        ];
    }

    public function getTabs(): array
    {
        return [
            'All' => Tab::make()
                ->badge(Member::query()->count()),
            'Active' => Tab::make()
                ->badge(Member::query()->where('status', 'Active')->count())
                ->badgeColor('success')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'Active')),
            'Inactive' => Tab::make()
                ->badge(Member::query()->where('status', 'Inactive')->count())
                ->badgeColor('danger')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'Inactive')),
        ];
    }
}
