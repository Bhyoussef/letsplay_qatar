<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = [
        'match_id',
        'name',
    ];

    public function match()
    {
        return $this->belongsTo(GameMatch::class, 'match_id');
    }

    public function participants()
    {
        return $this->hasMany(MatchParticipant::class, 'team_id');
    }
}
