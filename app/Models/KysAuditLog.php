<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KysAuditLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'ip_address',
        'user_agent',
        'status',
        'data'

    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
