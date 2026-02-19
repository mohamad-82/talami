<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(){
        $transactions = Transaction::all();
        return view('Transactions.index',compact('transactions'));
    }

    public function create(){
        return view('Transactions.create');
    }

    public function store(Request $request){
        $transaction =  Transaction::create([
            'wallet_id' => $request->wallet_id,
            'amount_toman' => $request->amount_toman,
            'payment_gateway_id' => $request->payment_gateway_id,
            'data_gateway' => $request->data_gateway,
            'status' => $request->status,
            'description' => $request->description,



        ]);
        return redirect()->route('Transactions.index');
    }
}
