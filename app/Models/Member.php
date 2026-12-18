<?php

namespace App\Models;

use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;
use App\Enums\MemberStatus;
use Illuminate\Database\Eloquent\Builder;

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

        // Remove the old picture from disk when it is replaced in the admin panel...
        static::updating(function (Member $member): void {
            foreach (['official_photo', 'profile_document'] as $column) {
                if ($member->isDirty($column) && $member->getOriginal($column)) {
                    Storage::disk('private')->delete($member->getOriginal($column));
                }
            }
        });

        // forceDeleted, not deleted: a normal (soft) delete must keep the files so the member can be restored.
        static::forceDeleted(function (Member $member): void {
            foreach (['official_photo', 'profile_document'] as $column) {
                if ($member->{$column}) {
                    Storage::disk('private')->delete($member->{$column});
                }
            }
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

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'date_invested' => 'date',
        ];
    }

    /* ---------- scopes ---------- */

    /** The order used on the public Members page: A to Z by the name shown there (first name, then last name). */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('first_name')->orderBy('last_name');
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('status', MemberStatus::Active->value);
    }

    /* ---------- accessors ---------- */

    /** The name shown on the public website: first name + last name (no middle name). */
    protected function displayName(): Attribute
    {
        return Attribute::get(
            fn(): string => trim($this->first_name . ' ' . $this->last_name)
        );
    }

    /** First, middle and last name together. Used in the admin panel. */
    protected function fullName(): Attribute
    {
        return Attribute::get(
            fn(): string => trim(implode(' ', array_filter([$this->first_name, $this->middle_name, $this->last_name])))
        );
    }

    /** Full URL of the picture, or null when the member has none. Uses the current host, so it also works on 127.0.0.1. */
    protected function officialPhotoUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (! $this->official_photo) {
                return null;
            }

            try {
                return Storage::disk('private')->temporaryUrl($this->official_photo, now()->addHours(6));
            } catch (\Throwable) {
                return null; // the site shows the initials picture instead of failing
            }
        });
    }

    protected function age(): Attribute
    {
        return Attribute::get(fn(): ?int => $this->date_of_birth?->age);
    }

    /**
     * The shape the public Members page (public/site/js/members-page.js) expects.
     * The keys are the ones that script uses, so they differ from the column names:
     * name = first + last name, role = position, church = the church's name.
     * The middle name is deliberately not sent to the public page.
     *
     * @return array<string, string>
     */
    public function toPublicArray(): array
    {
        return [
            'name' => $this->display_name,
            'role' => (string) $this->position,
            'dob' => $this->date_of_birth->format('Y-m-d'),
            'photo' => $this->official_photo_url ?? '',
            'address' => (string) $this->address,
            'date_invested' => $this->date_invested->format('Y-m-d'),
            'church' => (string) ($this->church?->name ?? ''),
            'status' => (string) $this->status,
        ];
    }

    public function getNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }
}
