<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FirstRoundMatches extends Model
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
    protected $primaryKey = 'first_round_first_game_id';

    /**
     * Relationships => Belongs To
     */
    //  with User Model / users table
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }




    // with FirtRoundMatch first_round_matches table
    // public function first_prediction()
    // {
    //     return $this->belongsTo(FirstGame::class, 'prediction_id');
    // }

    // // with FirtRoundMatch first_round_matches table => I think this is wrong!!
    // public function second_prediction()
    // {
    //     return $this->belongsTo(FirstGame::class, 'prediction_id_2');
    // }
}
