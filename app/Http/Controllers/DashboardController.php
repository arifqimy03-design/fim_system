<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller 
{
    public function index() 
    {
        $user = Auth::user();

        // Handle Unauthorized User (Tier 3)
        // If status is not active, block access even if they are logged in.
        if ($user->status !== 'active') {
            abort(403, 'Unauthorized: Your account is pending approval.');
        }

        // Fetch Dashboard Data
        $history = DB::table('audit_logs')->orderBy('timestamp', 'desc')->get();
        
        $maintenance = DB::table('system_settings')
            ->where('setting_key', 'maintenance_mode')
            ->value('setting_value') ?? 0;
        
        $lastSeen = DB::table('system_settings')
            ->where('setting_key', 'agent_last_seen')
            ->value('setting_value') ?? 0;
        
        $agentOnline = (time() - (int)$lastSeen) < 30;

        return view('dashboard', compact('history', 'maintenance', 'agentOnline'));
    }
}