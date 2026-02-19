<?php

namespace App\Http\Controllers;

use App\Models\PaymentGateways;
use Illuminate\Http\Request;

class PaymentGatewaysController extends Controller
{
    public function index(){
        $PaymentGateways=PaymentGateways::all();
        return view('PaymentGateways.index',compact('PaymentGateways'));

    }
    public function create(){
        return view('PaymentGateways.create');
    }

    public function store(Request $request){
        $PaymentGateways= PaymentGateways::create([
            'name'=>$request->name,
            'code'=>$request->code,
            'config'=>$request->config,
            'is_active'=>$request->is_active,
            'priority'=>$request->priority,
        ]);
        return redirect()->route('payment_gateways.index');
    }
}
