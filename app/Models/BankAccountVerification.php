<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankAccountVerification extends Model
{
    protected $fillable = [
        'bank_account_id',
        'status',
        'provider',
        'reference_id',
        'response_data',
        'verified_at',



    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
