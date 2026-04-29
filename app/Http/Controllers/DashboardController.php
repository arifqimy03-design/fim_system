<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Total files being watched
        $totalProtected = DB::table('file_inventory')->count();

        // Total successful healing actions
        $healingEvents = DB::table('audit_logs')->where('event_type', 'HEALED')->count();

        // Fetch logs (Latest first)
        $history = DB::table('audit_logs')->orderBy('timestamp', 'desc')->get();

        return view('dashboard', compact('totalProtected', 'healingEvents', 'history'));
    }
}