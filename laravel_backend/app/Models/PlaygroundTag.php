<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlaygroundTag extends Model
{
    protected $fillable = [
        'playground_id',
        'name_en',
        'name_ar',
    ];

    public function playground()
    {
        return $this->belongsTo(Playground::class);
    }
}
