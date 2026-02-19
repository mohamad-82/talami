<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class wallet_transaction extends Model
{
    protected $fillable = [
        'wallet_id',
        'type',
        'amount_toman',
        'amount_gold',
        'description',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
