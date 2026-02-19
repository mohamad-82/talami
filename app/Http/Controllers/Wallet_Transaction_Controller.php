<?php

namespace App\Http\Controllers;

use App\Models\wallet_transacation;
use Illuminate\Http\Request;

class Wallet_Transaction_Controller extends Controller
{
    public function index()
    {
        $wallet_transaction = wallet_transacation::all();

        return view('wallets_transactions.index', compact('wallet_transaction'));
    }

    public function create()
    {
        return view('wallets_transactions.create');
    }

    public function store(Request $request)
    {
       $wallet_transaction = wallet_transaction::create([
            'wallet_id'     => $request->wallet_id,
            'type'          => $request->type,
            'amount_toman'  => $request->amount_toman,
            'amount_gold'   => $request->amount_gold,
            'description'   => $request->description,
        ]);

        return redirect()->route('wallet_transactions.index');
    }
}
