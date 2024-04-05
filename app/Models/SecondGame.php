<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecondGame extends Model
{
    use HasFactory;

    // fillable
    protected $fillable = [
        'prediction_name',
        'user_id'
    ];

    /**
     * Relationships => Belongs To
     */
    //  with User Model / users table
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
