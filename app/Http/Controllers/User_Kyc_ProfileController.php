<?php

namespace App\Http\Controllers;


use App\Models\User_Kyc_Profile;
use Illuminate\Http\Request;




class User_Kyc_ProfileController extends Controller
{
    public function index(){
        $userk =User_Kyc_Profile::all();
        return view('User_Kyc_Profile.index',compact('userk'));
    }
    public function create(){
        return view('User_Kyc_Profile.create');
    }
    public function store(Request $request){
        $userk =User_Kyc_Profile::create([
            'user_id'=>$request->user_id,
            'current_level'=>$request->current_level,
            'is_verified'=>$request->is_verified,
            'risk_score'=>$request->risk_scores,
            'last_verified'=>$request->last_verified,
        ]);
        return redirect()->route('User_kyc_Profiles.index');
    }

}
