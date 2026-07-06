<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\ChangeLog;
use App\Models\Room;
use App\Models\Schedule;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_ruangan'       => Room::count(),
            'tersedia'            => Room::where('status', 'tersedia')->count(),
            'digunakan'           => Room::where('status', 'digunakan')->count(),
            'pemeliharaan'        => Room::where('status', 'pemeliharaan')->count(),
            'total_gedung'        => Building::count(),
            'jadwal_aktif_hari_ini' => Schedule::where('hari', strtolower(Carbon::now()->locale('id')->dayName))->count(),
        ];

        $recentLogs = ChangeLog::with('admin')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $statusDistribution = [
            'labels' => ['Tersedia', 'Digunakan', 'Pemeliharaan'],
            'data'   => [$stats['tersedia'], $stats['digunakan'], $stats['pemeliharaan']],
            'colors' => ['#4CAF50', '#F44336', '#FF9800'],
        ];

        return view('admin.dashboard', compact('stats', 'recentLogs', 'statusDistribution'));
    }
}
