<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentGateways extends Model
{
    PROTECTED $fillable = [
        'code',
        'name',
        'config',
        'is_active',
        'priority',
        ];
}
