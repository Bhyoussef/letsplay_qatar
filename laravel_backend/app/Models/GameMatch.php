<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Named GameMatch to avoid conflict with PHP reserved word 'match'
class GameMatch extends Model
{
    protected $table = 'matches';

    protected $fillable = [
        'playground_id',
        'category_id',
        'category_duration_id',
        'category_number_player_id',
        'creator_id',
        'room_id',
        'type',
        'start_at',
        'end_at',
        'price',
        'status',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
    ];

    // ─── Relationships ───────────────────────────────────────────────

    public function playground()
    {
        return $this->belongsTo(Playground::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function duration()
    {
        return $this->belongsTo(CategoryDuration::class, 'category_duration_id');
    }

    public function playerCount()
    {
        return $this->belongsTo(CategoryPlayerCount::class, 'category_number_player_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function teams()
    {
        return $this->hasMany(Team::class, 'match_id');
    }

    public function participants()
    {
        return $this->hasMany(MatchParticipant::class, 'match_id');
    }

    public function invitations()
    {
        return $this->hasMany(MatchInvitation::class, 'match_id');
    }

    public function scores()
    {
        return $this->hasMany(MatchScore::class, 'match_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'match_id');
    }
}
