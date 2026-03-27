<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentCard extends Model
{
    protected $fillable = [
        'user_id',
        'card_token',
        'card_bin',
        'card_last4',
        'card_holder',
        'card_scheme',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
