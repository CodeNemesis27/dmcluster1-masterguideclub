<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MemberDocumentController extends Controller
{
    public function __invoke(Member $member)
    {
        $disk = Storage::disk(config('filesystems.member_documents'));

        abort_unless(
            $member->profile_document && $disk->exists($member->profile_document),
            404,
            'This member has no profile document yet.',
        );

        return $disk->download(
            $member->profile_document,
            Str::slug("{$member->first_name} {$member->last_name}") . '-profile.pdf',
        );
    }
}
