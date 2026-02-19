<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestWIthdraw extends Model
{
    protected $fillable = [
        'amount_toman',
        'status',
        'wallet_transaction_id',
    ];
}
