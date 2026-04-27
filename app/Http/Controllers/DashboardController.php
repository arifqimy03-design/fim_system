<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Count how many files are in your metadata table
        $totalProtected = DB::table('file_inventory')->count();

        // 2. Count "Healed" events from your logs
        $healingEvents = DB::table('audit_logs')
            ->where('event_type', 'LIKE', '%Healed%')
            ->count();

        // 3. Get the latest 10 logs for the table
        $history = DB::table('audit_logs')
            ->orderBy('timestamp', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard', compact('totalProtected', 'healingEvents', 'history'));
    }
}