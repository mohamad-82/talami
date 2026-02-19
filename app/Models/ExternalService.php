<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExternalService extends Model
{
    protected $fillable = [
        'name',
        'service_type',
        'config',
        'is_active',
    ];
}
