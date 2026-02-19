<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_document extends Model
{
   protected $fillable = [
       'user_id',
       'type',
       'file_path',
       'status',
       'reviewed_by',
       'reviewed_at',
       'description',

   ];


   public function user()
   {
       return $this->belongsTo(user::class);
   }

}
