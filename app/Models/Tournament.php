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
        'tiebreakers', 'predictions_close_at', 'confirmed_qualifiers',
    ];

    protected function casts(): array
    {
        return [
            'tiebreakers' => AsEnumCollection::of(Tiebreaker::class),
            'predictions_close_at' => 'datetime',
            'confirmed_qualifiers' => 'array',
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

    /** Tornei in cui ora si possono creare schedine. */
    public function scopeAcceptingEntries($query)
    {
        $query->whereIn('slug', config('football.open_tournaments'));

        if (! config('football.ignore_deadline')) {
            $query->where(fn ($q) => $q->whereNull('predictions_close_at')->orWhere('predictions_close_at', '>', now()));
        }
    }

    /**
     * Il torneo mostrato nelle pagine pubbliche: il primo tra quelli aperti
     * (config football.open_tournaments), altrimenti l'ultimo creato.
     */
    public static function active(): ?self
    {
        $slugs = config('football.open_tournaments', []);

        return static::whereIn('slug', $slugs)->get()
            ->sortBy(fn (self $t) => array_search($t->slug, $slugs))
            ->first()
            ?? static::latest('id')->first();
    }

    public function predictionsAreOpen(): bool
    {
        return $this->predictions_close_at === null || now()->lt($this->predictions_close_at);
    }

    /**
     * Si possono ancora modificare i pronostici? Fino alla scadenza, oppure
     * sempre in locale con FOOTBALL_IGNORE_DEADLINE.
     */
    public function predictionsEditable(): bool
    {
        return config('football.ignore_deadline') || $this->predictionsAreOpen();
    }
}
