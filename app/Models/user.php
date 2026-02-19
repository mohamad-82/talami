<?php

namespace App\Models;

use App\Http\Controllers\Identity_VerificationsController;
use Illuminate\Database\Eloquent\Model;

class user extends Model
{
    protected $fillable = [

        'name',
        'phone',
        'password',
        'role_id',
        'token',
        'birth_date',
    ];

//RELATION--------------------------------------------------------------------------------------------------------------

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function Profile()
    {
        return $this->hasOne(UserProfile::class);
    }


    public function kycprofile()
    {
        return $this-> hasOne(User_Kyc_Profile::class);
    }

    public function identity()
    {
        return $this->hasMany(Identity_Verifications::class);
    }

    public function  documents()
    {
        return $this->hasMany(User_document::class);

    }

    public function  wallet()

    {
        return $this->hasone(wallet::class);

    }

    public function wallet_transaction()
    {
        return $this->hasMany(wallet_transaction::class);

    }

    public function bankaccount ()
    {
        return $this->hasMany(bankaccount::class);
    }

    public function bankaccount_transaction()
    {
        return $this->hasmany(BankAccountVerification::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function Kysauditlog()
    {
        return $this->hasMany(KysAuditLog::class);
    }

}














