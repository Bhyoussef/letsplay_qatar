<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'en_name',
        'ar_name',
        'icon',
        'status',
    ];

    // ─── Relationships ───────────────────────────────────────────────

    public function durations()
    {
        return $this->hasMany(CategoryDuration::class);
    }

    public function playerCounts()
    {
        return $this->hasMany(CategoryPlayerCount::class, 'category_id');
    }

    public function playgrounds()
    {
        return $this->belongsToMany(Playground::class, 'playground_categories');
    }

    public function matches()
    {
        return $this->hasMany(GameMatch::class);
    }

    public function userFans()
    {
        return $this->belongsToMany(User::class, 'user_favorite_categories');
    }
}
