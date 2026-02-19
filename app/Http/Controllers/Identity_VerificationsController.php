<?php

namespace App\Http\Controllers;

use App\Models\identity_verifications;
use Illuminate\Http\Request;


class Identity_VerificationsController extends Controller
{
    public function index(){
        $identity = identity_verifications::all();
        return view('identity_verifications.index',compact('identity'));
    }

    public function create(){
        return view('identity_verifications.create');
    }

    public function store(Request $request){
        $identity = identity_verifications::create([
            'user_id' => $request->user_id,
            'verification_type' => $request-> verification_type,
            'provider' => $request->provider,
            'target_value' => $request->target_value,
            'status' => $request->status,
            'response_data' => $request->response_data,
            'reference_id' => $request->reference_id,
            'verified_at' => $request->verified_at,
        ]);
        return redirect()->route('identity_verifications.index');
    }
}
