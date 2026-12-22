<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Team extends Model
{
    protected $fillable = ['name', 'flag_code', 'fifa_code', 'fifa_ranking'];

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class)->withPivot('position');
    }
}
