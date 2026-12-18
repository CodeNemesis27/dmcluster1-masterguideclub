<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Church extends Model
{
    protected $fillable = [
        'name'
    ];

    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }
}
