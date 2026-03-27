<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryPlayerCount extends Model
{
    protected $table = 'category_player_counts';

    protected $fillable = [
        'category_id',
        'players_count',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
