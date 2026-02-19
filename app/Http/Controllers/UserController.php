<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;


class UserController extends Controller
{
    public function index(){
        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function create(){

        return view('users.create');
    }

    public function store(Request $request){
         User::create([
            'name' => $request->name,
            'password' => $request->password,
            'phone' => $request->phone,
            'role_id' => $request->role_id,
            'birth_date' => $request->birth_date,

        ]);
        return redirect()->route('users.index')->with('success', 'User created successfully');
    }

    public function edit($id){

        $users = User::find($id);
        if (!$users)return 'not found id';

        return view('users.edit', compact('users'));

    }

    public function update(Request $request, $id){
        $users = User::find ($id);
        if (!$users)return 'not found id';
        $users->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'password' => bcrypt($request->password),
            'role_id' => $request->role_id,
        ]);
        return redirect()->route('users.index')->with('success', 'User updated successfully');
    }

    public function destroy($id){

        $users = User::find($id);
        if (!$users)return 'not found id';
        $users->delete();
        return redirect()->route('users.index')->with('success', 'User deleted successfully');
    }


}
