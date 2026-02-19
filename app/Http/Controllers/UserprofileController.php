<?php

namespace App\Http\Controllers;

use App\Models\userprofile;
use Illuminate\Http\Request;

class UserprofileController extends Controller
{
    public function index(){
        $userprofile = Userprofile::all();
        return $userprofile;
    }

    public function create(){
        return view('UserProfiles.create');
    }

    public function store(Request $request){
        $userprofile=userprofile::create([
            'user_id' => $request->user_id,
            'national_code'=>$request->national_code,
            'birth_date'=>$request->birth_date,
            'father_name'=>$request->father_name,
        ]);
        return redirect()->route('UserProfiles.index')->with('success','Data Saved');

    }

    public function edit($id){
        $userprofile=userprofile::find($id);
        if(!$userprofile)return 'not found';

        return view('UserProfiles.edit',compact('userprofile'));
    }

    public function update(Request $request,$id){
        $userprofile=userprofile::find($id);
        if(!$userprofile)return 'not found';
        $userprofile->update([
            'national_code'=>$request->national_code,
            'birth_date'=>$request->birth_date,
            'father_name'=>$request->father_name,
        ]);
        return redirect()->route('UserProfiles.index')->with('success','Data Updated');

    }

    public function destroy($id){
        $userprofile=userprofile::find($id);
        if(!$userprofile)return 'not found';
        $userprofile->delete();
        return redirect()->route('UserProfiles.index')->with('success','Data Deleted');
    }


}
