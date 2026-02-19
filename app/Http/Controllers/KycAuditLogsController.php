<?php

namespace App\Http\Controllers;
use App\Models\KysAuditLog;
use Illuminate\Http\Request;

class KycAuditLogsController extends Controller
{
  public function index(){
      $logs = KysAuditLog::all();
      return view('kycAuditLogs.index', compact('logs'));
  }
  public function create(){
      return view('kycAuditLogs.create');
  }

  public function store(Request $request){
      $log =  KysAuditLog::create([
          'user_id' => $request->id,
          'action' => $request->action,
          'ip_address' => $request->ip_address,
          'user_agent' => $request->user_agent,
          'status' => $request->status,
          'data' => $request->data,


      ]);

      return redirect()->route('kycAuditLogs.index');
  }


}
