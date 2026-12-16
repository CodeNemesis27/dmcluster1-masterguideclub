<?php

namespace App\Enums;

/**
 * Membership status. Stored as text in the `members.status` column.
 */
enum MemberStatus: string
{
    case Active = 'Active';
    case Inactive = 'Inactive';

    /**
     * Options for dropdowns and toggles: [value => label].
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $case) {
            $options[$case->value] = $case->value;
        }

        return $options;
    }
}
