<?php

namespace App\Services;

use App\Models\Member;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Support\Str;

class MemberQrCode
{
    /**
     * The address encoded in the QR code. It only contains the member's random UUID,
     * so it never changes and is safe to print on cards and documents.
     */
    public function url(Member $member): string
    {
        $url = route('members.personal-data-sheet', ['member' => $member->uuid]);

        // Behind Laravel Cloud's proxy a request can look like plain http. A printed QR code must always carry https.
        return app()->isProduction() ? Str::replaceStart('http://', 'https://', $url) : $url;
    }

    /** Raw PNG bytes of the member's QR code. */
    public function png(Member $member, int $size = 600): string
    {
        return (new Builder(
            writer: new PngWriter(),
            data: $this->url($member),
            errorCorrectionLevel: ErrorCorrectionLevel::Medium,
            size: $size,
            margin: 20,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
        ))->build()->getString();
    }
}
