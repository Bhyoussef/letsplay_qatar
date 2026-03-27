<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlaygroundWorkingShift extends Model
{
    protected $fillable = [
        'playground_id',
        'day',
        'shift',
        'open_at',
        'close_at',
    ];

    public function playground()
    {
        return $this->belongsTo(Playground::class);
    }
}
