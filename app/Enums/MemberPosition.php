<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum MemberPosition: string implements HasLabel
{
    case President = 'President';
    case ClubDirector = 'Club Director';
    case Treasurer = 'Treasurer';
    case Secretary = 'Secretary';

    public function getLabel(): string
    {
        return $this->value;
    }
}
