<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inspection;
use App\Models\Gi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalLaporan = Inspection::where('status', 'terkirim')->count();
        $totalDraft = Inspection::where('status', 'draft')->count();
        $totalGi = Gi::count();

        $perGi = Inspection::where('status', 'terkirim')
            ->selectRaw('gi_id, count(*) as total')
            ->groupBy('gi_id')
            ->with('gi')
            ->get();

        $terbaru = Inspection::with(['gi', 'petugas'])
            ->where('status', 'terkirim')
            ->orderBy('id', 'desc')
            ->take(10)
            ->get();

        $activityLogs = \App\Models\ActivityLog::orderBy('id', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('totalLaporan', 'totalDraft', 'totalGi', 'perGi', 'terbaru', 'activityLogs'));
    }
}
