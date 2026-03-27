<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = [];

    // ─── Relationships ───────────────────────────────────────────────

    public function match()
    {
        return $this->hasOne(GameMatch::class, 'room_id');
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'room_members');
    }

    public function messages()
    {
        return $this->hasMany(RoomMessage::class);
    }
}
