<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MemberPersonalDataSheetController extends Controller
{
    /**
     * Opened by scanning a member's QR code: downloads their personal data sheet.
     * The route is public on purpose, the random UUID in the URL is the access token.
     */
    public function __invoke(Member $member): StreamedResponse
    {
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk(config('members.disk'));
        $path = $member->personal_data_sheet;

        abort_if(blank($path) || ! $disk->exists($path), 404);

        return $disk->download($path, "{$member->fileSlug()}-personal-data-sheet.pdf", [
            'Content-Type' => 'application/pdf',
            'X-Robots-Tag' => 'noindex, nofollow',
        ]);
    }
}
