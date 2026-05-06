<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller 
{
    public function index() 
    {
        // 1. Get logs
        $history = DB::table('audit_logs')->orderBy('timestamp', 'desc')->get();
        
        // 2. Get maintenance status
        $maintenance = DB::table('system_settings')
            ->where('setting_key', 'maintenance_mode')
            ->value('setting_value') ?? 0;
        
        // 3. Get Heartbeat
        $lastSeen = DB::table('system_settings')
            ->where('setting_key', 'agent_last_seen')
            ->value('setting_value') ?? 0;
        
        // 4. Calculate if agent is online (within 30 seconds)
        $agentOnline = (time() - (int)$lastSeen) < 30;

        return view('dashboard', compact('history', 'maintenance', 'agentOnline'));
    }

    public function toggleMaintenance() 
    {
        // Fetch current value
        $current = DB::table('system_settings')
            ->where('setting_key', 'maintenance_mode')
            ->value('setting_value');
        
        // If it's 1, make it 0. If it's 0 (or anything else), make it 1.
        $newValue = ($current == 1) ? 0 : 1;

        DB::table('system_settings')->updateOrInsert(
            ['setting_key' => 'maintenance_mode'],
            ['setting_value' => $newValue]
        );

        return back();
    }
}