<?php

namespace App\Http\Controllers;

use App\Models\wallet;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function index(){
        $wallet = Wallet::all();
        return view('wallets.index', compact('wallet'));
    }

    public function create(){
        return view('wallets.create');

    }

    public function store(Request $request){
        $wallet =wallet::create([
            'user_id' => $request->user_id,
            'balance_toman' => $request->balance_toman,
            'balance_gold' => $request->balance_gold,
        ]);
        return redirect()->route('wallets.index')->with(' successfully');

    }



}
