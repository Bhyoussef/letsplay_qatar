<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FriendMessage extends Model
{
    protected $fillable = [
        'room_id',
        'user_id',
        'message',
    ];

    public function room()
    {
        return $this->belongsTo(FriendRoom::class, 'room_id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
