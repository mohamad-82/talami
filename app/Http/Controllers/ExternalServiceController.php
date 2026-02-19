<?php

namespace App\Http\Controllers;

use App\Models\ExternalService;
use Illuminate\Http\Request;

class ExternalServiceController extends Controller
{
    public function index(){
        $externalServices = ExternalService::all();
        return view('externalservices.index',compact('externalServices'));
    }

    public function create(){
        return view('externalservices.create');
    }

    public function store(Request $request){
        $externalServices = ExternalService::create([
            'name' => $request->name,
            'service_type' => $request->service_type,
            'config' => $request->config,
            'is_active' => $request->is_active,
        ]);
        return redirect()->route('ExternalServices.index');
    }
}
