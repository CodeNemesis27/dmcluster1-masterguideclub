<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Contracts\View\View;

class MemberController extends Controller
{
    /**
     * The public Members page. Two small queries (members and their churches); the cards, search and Active/Inactive
     * filter then run in the browser, so they feel instant.
     */
    public function index(): View
    {
        $members = Member::query()
            ->select(['first_name', 'last_name', 'position', 'date_of_birth', 'official_photo', 'address', 'date_invested', 'church_id', 'status'])
            ->with('church:id,name') // one extra query for all churches, not one per member
            ->ordered()
            ->get()
            ->map(fn(Member $member): array => $member->toPublicArray())
            ->values()
            ->all();

        $active = count(array_filter($members, fn(array $m): bool => $m['status'] === 'Active'));
        $inactive = count(array_filter($members, fn(array $m): bool => $m['status'] === 'Inactive'));

        $counts = [
            'All' => count($members),
            'Active' => $active,
            'Inactive' => $inactive,
        ];

        return view('site.members', compact('members', 'counts'));
    }
}
