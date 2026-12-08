<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Claim;
use App\Models\Report;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_students' => User::where('role', User::ROLE_STUDENT)->count(),
            'total_reports' => Report::count(),
            'lost_items' => Report::lost()->count(),
            'found_items' => Report::found()->count(),
            'pending_reports' => Report::where('status', Report::STATUS_PENDING)->count(),
            'pending_claims' => Claim::where('status', Claim::STATUS_PENDING)->count(),
            'returned_items' => Report::where('status', Report::STATUS_RETURNED)->count(),
        ];

        // Monthly report statistics for the last 6 months (database-agnostic)
        $startMonth = Carbon::now()->startOfMonth()->subMonths(5);
        $monthlyReports = Report::where('created_at', '>=', $startMonth)
            ->get(['type', 'created_at']);

        $monthlyLabels = [];
        $monthlyLost = [];
        $monthlyFound = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->startOfMonth()->subMonths($i);
            $key = $month->format('Y-m');
            $monthlyLabels[] = $month->format('M Y');

            $monthItems = $monthlyReports->filter(
                fn ($report) => $report->created_at->format('Y-m') === $key
            );

            $monthlyLost[] = $monthItems->where('type', Report::TYPE_LOST)->count();
            $monthlyFound[] = $monthItems->where('type', Report::TYPE_FOUND)->count();
        }

        // Most frequently reported categories (top 6)
        $topCategories = Category::withCount('reports')
            ->orderByDesc('reports_count')
            ->take(6)
            ->get();

        // Claim approval statistics
        $claimStats = [
            'pending' => Claim::where('status', Claim::STATUS_PENDING)->count(),
            'approved' => Claim::where('status', Claim::STATUS_APPROVED)->count(),
            'rejected' => Claim::where('status', Claim::STATUS_REJECTED)->count(),
        ];

        $chartData = [
            'lostVsFound' => [
                'labels' => ['Lost Reports', 'Found Reports'],
                'data' => [$stats['lost_items'], $stats['found_items']],
            ],
            'monthly' => [
                'labels' => $monthlyLabels,
                'lost' => $monthlyLost,
                'found' => $monthlyFound,
            ],
            'categories' => [
                'labels' => $topCategories->pluck('name')->values()->all(),
                'data' => $topCategories->pluck('reports_count')->values()->all(),
            ],
            'claims' => [
                'labels' => ['Pending', 'Approved', 'Rejected'],
                'data' => [$claimStats['pending'], $claimStats['approved'], $claimStats['rejected']],
            ],
        ];

        $recentReports = Report::with(['user', 'category'])->latest()->take(5)->get();
        $recentClaims = Claim::with(['user', 'report'])->latest()->take(5)->get();
        $latestUsers = User::where('role', User::ROLE_STUDENT)->latest()->take(5)->get();
        $recentActivities = ActivityLog::with('user')->latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'stats',
            'chartData',
            'recentReports',
            'recentClaims',
            'latestUsers',
            'recentActivities'
        ));
    }
}
