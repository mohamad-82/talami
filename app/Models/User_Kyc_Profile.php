<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_Kyc_Profile extends Model
{
    protected $fillable = [
        'user_id',
        'current_level',
        'is_verified',
        'risk_score',
        'last_verified',

    ];

    public function user (){
        return $this->belongsTo(User::class);
    }
}


