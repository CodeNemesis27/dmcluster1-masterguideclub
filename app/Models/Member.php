<?php

namespace App\Models;

use App\Enums\Gender;
use App\Enums\MemberPosition;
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
use Throwable;

class Member extends Model
{
    use SoftDeletes;

    private const FILE_COLUMNS = ['official_photo', 'personal_data_sheet'];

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
        'personal_data_sheet',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'date_invested' => 'date',
            'gender' => Gender::class,
            'position' => MemberPosition::class,
            'status' => MemberStatus::class,
        ];
    }

    protected static function booted(): void
    {
        // Random, unguessable identifier used in the public QR code link.
        static::creating(function (Member $member): void {
            if (blank($member->uuid)) {
                $member->uuid = (string) Str::uuid();
            }
        });

        // A replaced or removed upload must not stay behind in the bucket.
        static::updated(function (Member $member): void {
            foreach (self::FILE_COLUMNS as $column) {
                if ($member->wasChanged($column)) {
                    static::deleteStoredFile($member->getOriginal($column));
                }
            }
        });

        // Soft-deleted members keep their files so they can be restored.
        static::forceDeleted(function (Member $member): void {
            foreach (self::FILE_COLUMNS as $column) {
                static::deleteStoredFile($member->{$column});
            }
        });
    }

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }

    protected function fullName(): Attribute
    {
        return Attribute::get(fn(): string => collect([$this->first_name, $this->middle_name, $this->last_name])
            ->filter()
            ->implode(' '));
    }

    public function fileSlug(): string
    {
        return Str::slug("{$this->last_name} {$this->first_name}") ?: "member-{$this->getKey()}";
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

    /** Full URL of the picture, or null when the member has none. Uses the current host, so it also works on 127.0.0.1. */
    protected function officialPhotoUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (! $this->official_photo) {
                return null;
            }

            try {
                return Storage::disk(config('members.disk'))
                    ->temporaryUrl($this->official_photo, now()->addHours(6));
            } catch (\Throwable $e) {
                report($e); // now it shows up in Logs instead of being hidden
                return null;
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
            'role' => $this->position?->value ?? '',
            'dob' => $this->date_of_birth->format('Y-m-d'),
            'photo' => $this->official_photo_url ?? '',
            'address' => (string) $this->address,
            'date_invested' => $this->date_invested->format('Y-m-d'),
            'church' => (string) ($this->church?->name ?? ''),
            'status' => $this->status?->value ?? '',
        ];
    }

    public function getNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    protected static function deleteStoredFile(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        try {
            Storage::disk(config('members.disk'))->delete($path);
        } catch (Throwable $exception) {
            // Never block saving a member because an old file could not be removed.
            report($exception);
        }
    }
}
