<?php

namespace App\Models;

use App\Enums\Tiebreaker;
use Illuminate\Database\Eloquent\Casts\AsEnumCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tournament extends Model
{
    protected $fillable = [
        'name', 'edition', 'slug',
        'qualifiers_per_group', 'best_thirds',
        'tiebreakers', 'predictions_close_at',
    ];

    protected function casts(): array
    {
        return [
            'tiebreakers' => AsEnumCollection::of(Tiebreaker::class),
            'predictions_close_at' => 'datetime',
        ];
    }

    public function groups(): HasMany
    {
        return $this->hasMany(Group::class)->orderBy('name');
    }

    public function matches(): HasMany
    {
        return $this->hasMany(FootballMatch::class);
    }

    public function entries(): HasMany
    {
        return $this->hasMany(Entry::class);
    }

    public function predictionsAreOpen(): bool
    {
        return $this->predictions_close_at === null || now()->lt($this->predictions_close_at);
    }
}
