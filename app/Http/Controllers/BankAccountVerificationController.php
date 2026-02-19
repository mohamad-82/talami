<?php

namespace App\Http\Controllers;

use App\Models\BankAccountVerification;
use Illuminate\Http\Request;

class BankAccountVerificationController extends Controller
{
    public function index(){
        $BankAccountVerification = BankAccountVerification::all();
        return view('BankAccountVerifications.index',compact('BankAccountVerification'));
    }

    public function create(){
        return view('BankAccountVerifications.create');

    }

    public function store(Request $request){
        $BankAccountVerification = BankAccountVerification::create([
            'bank_account_id' => $request->bank_account_id,
            'status' => $request->status,
            'provider'=>$request->provider,
            'reference_id'=>$request->reference_id,
            'response_data'=>$request->response_data,
            'verified_at'=>$request->verified_at,


        ]);
    }
}
