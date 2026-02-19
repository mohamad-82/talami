<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::all();
       return view('Roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view ('Roles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $roles=Role::create([
            'name'=>$request->name,
            'description'=>$request->description,
        ]);
        return redirect()->route('roles.index')->with('success','Role created successfully');

    }
    public function edit( $id)
    {
        $roles=Role::find ($id);
        if (!$roles)return 'not found id';
        return view('Roles.edit',compact('roles'));

    }

    public function update(Request $request, $id)
    {
        $roles=Role::find($id);
        if (!$roles)return 'not found id';
        $roles->update([
            'name'=>$request->name,
            'description'=>$request->description,

        ]);
        return redirect()->route('roles.index')->with('success','Role updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $roles=Role::find($id);
        if (!$roles)return 'not found id';
        $roles->delete();
        return redirect()->route('roles.index')->with('success','Role deleted successfully');

    }
}
