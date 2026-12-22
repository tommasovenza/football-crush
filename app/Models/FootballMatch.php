<?php

namespace App\Models;

use App\Enums\DecidedIn;
use App\Enums\Stage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Una partita. Si chiama FootballMatch perché "match" è una parola riservata di PHP.
 */
class FootballMatch extends Model
{
    protected $table = 'matches';

    protected $fillable = [
        'tournament_id', 'stage', 'group_id', 'slot',
        'home_source', 'away_source', 'home_team_id', 'away_team_id',
        'kickoff_at', 'home_goals', 'away_goals', 'decided_in', 'winner_team_id',
    ];

    protected function casts(): array
    {
        return [
            'stage' => Stage::class,
            'decided_in' => DecidedIn::class,
            'kickoff_at' => 'datetime',
        ];
    }

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function homeTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'home_team_id');
    }

    public function awayTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'away_team_id');
    }

    public function winner(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'winner_team_id');
    }

    public function predictions(): HasMany
    {
        return $this->hasMany(Prediction::class, 'match_id');
    }

    public function isPlayed(): bool
    {
        return $this->home_goals !== null && $this->away_goals !== null;
    }
}
