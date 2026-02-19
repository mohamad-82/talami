<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class wallet extends Model
{
    protected $fillable = [
        'user_id',
        'balance_toman',
        'balance_gold'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function  payments()
    {
        return $this->hasmany(Transaction::class);

    }
}
