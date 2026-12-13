<?php

namespace App\Models;

use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Member extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'church_id',
        'official_photo',
        'first_name',
        'middle_name',
        'last_name',
        'date_of_birth',
        'gender',
        'address',
        'phone_no',
        'position',
        'date_invested',
        'status',
        'profile_document',
    ];

    // Keeps the token out of API / JSON output
    protected $hidden = ['qr_token'];

    protected static function booted(): void
    {
        // Every new member gets a unique, unguessable token
        static::creating(function (Member $member): void {
            $member->qr_token = Str::random(32);
        });
    }

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }

    // The QR code as an SVG data URI, ready for <img src="...">
    public function qrImage(): string
    {
        $options = new QROptions(['eccLevel' => EccLevel::Q]);

        return (new QRCode($options))->render(route('members.document', $this->qr_token));
    }
}
