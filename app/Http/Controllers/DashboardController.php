<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Report;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $stats = [
            'lost_reports' => $user->reports()->lost()->count(),
            'found_reports' => $user->reports()->found()->count(),
            'active_reports' => $user->reports()
                ->whereIn('status', [Report::STATUS_PENDING, Report::STATUS_APPROVED])
                ->count(),
            'pending_claims' => $user->claims()
                ->where('status', Claim::STATUS_PENDING)
                ->count(),
        ];

        $recentReports = $user->reports()
            ->with('category')
            ->latest()
            ->take(5)
            ->get();

        $recentNotifications = $user->notifications()
            ->take(5)
            ->get();

        return view('student.dashboard', compact('user', 'stats', 'recentReports', 'recentNotifications'));
    }
}
