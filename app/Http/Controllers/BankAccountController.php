<?php

namespace App\Http\Controllers;
use App\Models\BankAccount;
use Illuminate\Http\Request;

class BankAccountController extends Controller
{
    public function index()
{

    $BankAccount = BankAccount::all();
    return view('BankAccount.index', compact('BankAccount'));

}

    public function create()
    {
        return view('BankAccount.create');

    }

    public function store(Request $request)
    {
        $BankAccount = BankAccount::create([
            'user_id' => $request->user_id,
            'bank_name' => $request->bank_name,
            'account_number' => $request->account_number,
            'sheba_number' => $request->sheba_number,
            'account_holder' => $request->account_holder,
            'is_default' => $request->is_default,
            'verified' => $request->verified,
        ]);
        return redirect()->route('BankAccount.index');
    }


}



