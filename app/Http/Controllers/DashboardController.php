<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // FORCE connection to XAMPP MySQL manually to avoid SQLite ghost
        $connection = DB::connection('mysql');

        // 1. Count how many files are in your metadata table
        $totalProtected = $connection->table('file_inventory')->count();

        // 2. Count "Healed" events from your logs
        $healingEvents = $connection->table('audit_logs')
            ->where('event_type', 'LIKE', '%Healed%')
            ->count();

        // 3. Get the latest 10 logs for the dashboard table
        $history = $connection->table('audit_logs')
            ->orderBy('timestamp', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard', compact('totalProtected', 'healingEvents', 'history'));
    }
}