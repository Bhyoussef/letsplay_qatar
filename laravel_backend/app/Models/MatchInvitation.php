<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchInvitation extends Model
{
    protected $fillable = [
        'match_id',
        'team_id',
        'user_id',
        'position',
        'status',
    ];

    public function match()
    {
        return $this->belongsTo(GameMatch::class, 'match_id');
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
