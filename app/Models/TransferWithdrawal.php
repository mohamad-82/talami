<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransferWithdrawal extends Model
{
    protected $fillable = [
        'method',
        'provider_transfer_id',
        'response_data',
        'request_withdraw_id',
        'status',
    ];
}
