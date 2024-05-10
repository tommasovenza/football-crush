<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlayedMatch extends Model
{
    use HasFactory;

    protected $table = 'played_matches';

    protected $fillable = [
        'match',
        'played',
    ];
}
