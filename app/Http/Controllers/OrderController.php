<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(){
        $orders = Order::all();
        return view('orders.index',compact('orders'));
    }

    public function create(){
        return view('orders.create');
    }

    public function store(Request $request){
        $order = Order::create([
            'user_id' => $request->user_id,
            'type' => $request->type,
            'weight' => $request->weight,
            'price_per_gram' => $request->price_per_gram,
            'fee_amount' => $request->fee_amount,
            'total_price' => $request->total_price,
            'status' => $request->status,

        ]);
        return redirect()->route('orders.index');
    }
}
