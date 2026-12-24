<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MatchGame extends Model
{
    protected $table = 'matches';

    protected $fillable = [
        'sport_id',
        'region_a_id',
        'region_b_id',
        'winner_region_id',
        'title',
        'stage',
        'venue',
        'outcome',
        'status',
        'scheduled_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
        ];
    }

    public function sport(): BelongsTo
    {
        return $this->belongsTo(Sport::class);
    }

    public function regionA(): BelongsTo
    {
        return $this->belongsTo(Region::class, 'region_a_id');
    }

    public function regionB(): BelongsTo
    {
        return $this->belongsTo(Region::class, 'region_b_id');
    }

    public function winner(): BelongsTo
    {
        return $this->belongsTo(Region::class, 'winner_region_id');
    }

    public function medals(): HasMany
    {
        return $this->hasMany(Medal::class, 'match_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'match_id');
    }
}
