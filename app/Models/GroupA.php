<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupA extends Model
{
    use HasFactory;

    protected $table = 'group_a';

    protected $fillable = [
        'team_name',
        'matches_played',
        'wins',
        'draws',
        'losses',
        'goals_scored',
        'goals_conceded',
        'goal_difference',
        'points',
    ];
}
