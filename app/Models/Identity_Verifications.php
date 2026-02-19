<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Identity_Verifications extends Model
{
    protected $fillable = [
        'user_id',
        'verification_type',
        'provider',
        'target_value',
        'status',
        'response_data',
        'reference_id',
        'verified_at'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
