<?php

namespace App\Models;

use App\Enums\BracketRound;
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

    /** Ancora della scheda che contiene la partita nell'elenco admin. */
    public function adminTab(): string
    {
        return $this->stage === Stage::Group
            ? 'girone-'.$this->group->name
            : BracketRound::fromStage($this->stage)->value;
    }

    /** Chi ha vinto ai rigori; null se la partita non è finita ai rigori. */
    public function penaltyWinner(): ?Team
    {
        return match (true) {
            $this->decided_in !== DecidedIn::Penalties || $this->winner_team_id === null => null,
            $this->winner_team_id === $this->home_team_id => $this->homeTeam,
            default => $this->awayTeam,
        };
    }

    public function hasTeams(): bool
    {
        return $this->home_team_id !== null && $this->away_team_id !== null;
    }

    /** Già iniziata, con le due squadre note, ma ancora senza risultato. */
    public function needsResult(): bool
    {
        return ! $this->isPlayed() && $this->hasTeams() && (bool) $this->kickoff_at?->isPast();
    }
}
