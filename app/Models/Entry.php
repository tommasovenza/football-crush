<?php

namespace App\Models;

use App\Enums\EntryType;
use App\Exceptions\TooManyEntriesException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Una schedina. */
class Entry extends Model
{
    public const MAX_PER_USER = 2;

    protected $fillable = ['user_id', 'tournament_id', 'name', 'type'];

    protected function casts(): array
    {
        return ['type' => EntryType::class];
    }

    protected static function booted(): void
    {
        static::creating(function (Entry $entry) {
            $count = static::where('user_id', $entry->user_id)
                ->where('tournament_id', $entry->tournament_id)
                ->count();

            if ($count >= self::MAX_PER_USER) {
                throw new TooManyEntriesException(self::MAX_PER_USER);
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function predictions(): HasMany
    {
        return $this->hasMany(Prediction::class);
    }
}
