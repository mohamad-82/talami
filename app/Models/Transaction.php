<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'wallet_id',
        'amount_toman',
        'payment_gateway_id',
        'data_gateway',
        'status',
        'description',

    ];

    public function user()
    {
        return $this->belongsTo(User::class);

    }
}
