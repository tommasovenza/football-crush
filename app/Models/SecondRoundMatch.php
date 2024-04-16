<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecondRoundMatch extends Model
{
    use HasFactory;

    // columns
    protected $fillable = [
        'winning_team',
        'losing_team',
        'match_results',
        'user_score_first_match'
    ];

    // primary key
    protected $primaryKey = 'second_round_first_game_id';

    /**
     * Relationships => Belongs To
     */
    //  with User Model / users table
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
