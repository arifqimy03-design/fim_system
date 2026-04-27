<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\FileInventory;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Fetch total monitored files from your metadata table
        $totalProtected = FileInventory::count();

        // 2. Fetch count of "Healed" events for the tile
        $healingEvents = DB::table('audit_logs')
            ->where('event_type', 'LIKE', '%Healed%')
            ->count();

        // 3. Fetch the full history (Audit Trail)
        $history = DB::table('audit_logs')
            ->orderBy('timestamp', 'desc')
            ->get();

        return view('dashboard', compact('totalProtected', 'healingEvents', 'history'));
    }
}