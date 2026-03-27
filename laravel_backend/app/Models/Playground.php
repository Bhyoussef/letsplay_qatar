<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Playground extends Model
{
    protected $fillable = [
        'merchant_id',
        'en_name',
        'ar_name',
        'en_description',
        'ar_description',
        'grass_type_en',
        'grass_type_ar',
        'full_address',
        'building_no',
        'zone_no',
        'street_no',
        'latitude',
        'longitude',
        'price',
        'main_image',
        'cr_file',
        'status',
    ];

    // ─── Relationships ───────────────────────────────────────────────

    public function merchant()
    {
        return $this->belongsTo(User::class, 'merchant_id');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'playground_categories');
    }

    public function tags()
    {
        return $this->hasMany(PlaygroundTag::class);
    }

    public function workingShifts()
    {
        return $this->hasMany(PlaygroundWorkingShift::class);
    }

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'playground_favorites');
    }

    public function matches()
    {
        return $this->hasMany(GameMatch::class);
    }
}
