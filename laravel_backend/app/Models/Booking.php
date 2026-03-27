<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'match_id',
        'amount',
        'status',
        'expiration_time',
    ];

    protected $casts = [
        'expiration_time' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function match()
    {
        return $this->belongsTo(GameMatch::class, 'match_id');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
