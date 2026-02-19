<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index(){

        $setting= Setting::all();

        return view('settings.index',compact('setting'));
    }

    public function create(){
        return view('Settings.create');
    }

    public function store(Request $request){

        $setting = Setting::create([
            'key' => $request->key,
            'value' => $request->value,

        ]);
        return redirect()->route('Settings.index');
    }

}
