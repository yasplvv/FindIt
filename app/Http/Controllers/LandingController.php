<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Report;
use App\Models\User;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $stats = [
            'active_lost' => Report::approvedActive()->lost()->count(),
            'active_found' => Report::approvedActive()->found()->count(),
            'returned_items' => Report::where('status', Report::STATUS_RETURNED)->count(),
            'registered_students' => User::where('role', User::ROLE_STUDENT)->where('is_active', true)->count(),
        ];

        $recentFound = Report::with('category')
            ->approvedActive()
            ->found()
            ->latest()
            ->take(4)
            ->get();

        $recentLost = Report::with('category')
            ->approvedActive()
            ->lost()
            ->latest()
            ->take(4)
            ->get();

        $popularCategories = Category::withCount([
            'reports' => fn ($query) => $query->whereIn('status', [Report::STATUS_APPROVED, Report::STATUS_RETURNED]),
        ])
            ->orderByDesc('reports_count')
            ->take(6)
            ->get();

        return view('landing', compact('stats', 'recentFound', 'recentLost', 'popularCategories'));
    }
}
