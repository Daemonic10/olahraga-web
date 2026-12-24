<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sport extends Model
{
    protected $fillable = ['name', 'drive_url'];

    public function matches(): HasMany
    {
        return $this->hasMany(MatchGame::class);
    }

    public function medals(): HasMany
    {
    return $this->hasMany(Medal::class, 'sport_id');
    }
}
