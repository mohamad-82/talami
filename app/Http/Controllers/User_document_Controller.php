<?php

namespace App\Http\Controllers;

use App\Models\User_document;
use Illuminate\Http\Request;

class User_document_Controller extends Controller
{
    public function index(){
        $user_documents = User_document::all();
        return view('User_documents.index', compact('user_documents'));
    }

    public function create(){
        return view('User_documents.create');
    }

    public function store(Request $request){
        $user_document = User_document::create([
            'user_id' => $request->user_id,
            'type'=>$request->type,
            'file_path'=>$request->file_path,
            'status'=>$request->status,
            'reviewed_by'=>$request->reviewed_by,
            'reviewed_at'=>$request->reviewed_at,
            'description'=>$request->description,
        ]);
        return redirect()->route('user_documents.index');
    }
}

