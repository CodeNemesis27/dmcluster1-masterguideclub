<?php

namespace App\Services;

use App\Models\Member;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\File;

class MembersPdfExport
{
    /**
     * Render the members as an A4 landscape PDF and return the raw bytes.
     *
     * @param  Collection<int, Member>  $members
     */
    public function render(Collection $members): string
    {
        // dompdf keeps its font cache in storage/fonts, which is not in git.
        // Make sure it exists on a fresh deploy (Laravel Cloud wipes the disk on every deploy).
        File::ensureDirectoryExists(storage_path('fonts'));

        return Pdf::loadView('pdf.members', [
            'members' => $members,
            'generatedAt' => now(),
        ])
            ->setPaper('a4', 'landscape')
            ->output();
    }
}
