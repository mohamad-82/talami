<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class userprofile extends Model
{
    protected $fillable = [
        'user_id',
        'national_code',
        'birth_date',
        'father_name',
    ];


    //RELATION ----------------------------------------------------------------------------------------------------------


    public function user()
    {
        return $this->belongsTo(user::class);
    }

}


