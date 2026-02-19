<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    protected $fillable = [
        'user_id',
        'bank_name',
        'account_number',
        'sheba_number',
        'account_holder',
        'is_default',
        'verified',
    ];
    public function user ()
    {
        return $this->belongsTo(User::class);
    }
}
