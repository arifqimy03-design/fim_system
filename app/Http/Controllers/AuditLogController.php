<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
public function index(Request $request)
{
    // Filter out the NULL rows from your database
    $query = \App\Models\AuditLog::whereNotNull('timestamp')
                                ->whereNotNull('status');

    // Filtering logic
    if ($request->filled('status')) $query->where('status', 'like', '%' . $request->status . '%');
    if ($request->filled('user')) $query->where('user_name', 'like', '%' . $request->user . '%');
    if ($request->filled('ip')) $query->where('ip_address', 'like', '%' . $request->ip . '%');

    $logs = $query->orderBy('timestamp', 'desc')->get();
    return view('dashboard', compact('logs'));
}
}