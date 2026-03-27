<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'password',
        'avatar',
        'gender',
        'phone_verified_at',
        'banned',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'phone_verified_at' => 'datetime',
        'banned' => 'boolean',
    ];

    // ─── Relationships ───────────────────────────────────────────────

    public function favoriteCategories()
    {
        return $this->belongsToMany(Category::class, 'user_favorite_categories');
    }

    public function favoritePlaygrounds()
    {
        return $this->belongsToMany(Playground::class, 'playground_favorites');
    }

    public function createdMatches()
    {
        return $this->hasMany(GameMatch::class, 'creator_id');
    }

    public function participations()
    {
        return $this->hasMany(MatchParticipant::class);
    }

    public function invitations()
    {
        return $this->hasMany(MatchInvitation::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function savedCards()
    {
        return $this->hasMany(PaymentCard::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // Helper: users this user has played with most
    public function frequentPlayers()
    {
        return User::select('users.*')
            ->join('match_participants as mp1', 'mp1.user_id', '=', 'users.id')
            ->join('match_participants as mp2', function ($join) {
                $join->on('mp2.match_id', '=', 'mp1.match_id')
                    ->where('mp2.user_id', '=', $this->id);
            })
            ->where('users.id', '!=', $this->id)
            ->groupBy('users.id')
            ->orderByRaw('COUNT(mp1.id) DESC')
            ->limit(10)
            ->get();
    }
}
