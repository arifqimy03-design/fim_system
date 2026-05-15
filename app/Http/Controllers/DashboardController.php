<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller 
{
    public function index(Request $request) 
    {
        $user = Auth::user();

        if ($user->status !== 'active') {
            abort(403, 'Unauthorized');
        }

        // Capture sorting parameters
        $sortField = $request->query('sort', 'timestamp'); 
        $sortOrder = $request->query('order', 'desc');

        // Fetch logs with dynamic sorting
        $history = DB::table('audit_logs')
            ->orderBy($sortField, $sortOrder)
            ->get();
        
        $maintenance = DB::table('system_settings')
            ->where('setting_key', 'maintenance_mode')
            ->value('setting_value') ?? 0;
        
        $lastSeen = DB::table('system_settings')
            ->where('setting_key', 'agent_last_seen')
            ->value('setting_value') ?? 0;
        
        $agentOnline = (time() - (int)$lastSeen) < 30;

        return view('dashboard', [
            'logs' => $history, 
            'maintenance' => $maintenance, 
            'agentOnline' => $agentOnline
        ]);
    }
}