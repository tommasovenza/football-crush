<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prediction extends Model
{
    use HasFactory;

    // primary key
    protected $primaryKey = 'prediction_id';
    // columns
    protected $fillable = [
        'prediction_name',
        'total_score',
        'score_first_match',
        'score_second_match',
        'score_third_match',
    ];
}
