<?php

namespace App\Http\Controllers;

use App\Models\RequestWIthdraw;
use Illuminate\Http\Request;

class RequestWithdrawController extends Controller
{
    public function index(){
        $RequestWithdraw =  RequestWithdraw::all();
        return view('RequestWithdraw.index', compact('RequestWithdraw'));
    }

    public function create(){
        return view('RequestWithdraw.create');
    }

    public function store(Request $request){
        $RequestWithdraw = RequestWithdraw::create([
            'wallet_transaction_id' => $request->wallet_transaction_id,
            'amount_toman' => $request->amount_toman,
            'status' => $request->status,

        ]);
    }
}
