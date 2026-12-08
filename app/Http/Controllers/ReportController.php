<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Report;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use RuntimeException;

class ReportController extends Controller
{
    public function browse(Request $request): View
    {
        $query = Report::with('category')
            ->withExists([
                'claims as has_approved_claim' => fn ($q) => $q->where('status', Claim::STATUS_APPROVED),
            ])
            ->approvedActive();

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->whereLike('item_name', "%{$search}%")
                    ->orWhereLike('description', "%{$search}%")
                    ->orWhereLike('brand', "%{$search}%")
                    ->orWhereLike('color', "%{$search}%")
                    ->orWhereLike('location', "%{$search}%")
                    ->orWhereLike('additional_details', "%{$search}%");
            });
        }

        if ($categoryId = $request->input('category')) {
            $query->where('category_id', $categoryId);
        }

        if (in_array($request->input('type'), [Report::TYPE_LOST, Report::TYPE_FOUND], true)) {
            $query->where('type', $request->input('type'));
        }

        if ($location = trim((string) $request->input('location'))) {
            $query->whereLike('location', "%{$location}%");
        }

        if ($date = $request->input('date')) {
            $query->whereDate('report_date', $date);
        }

        if ($request->input('sort') === 'oldest') {
            $query->orderBy('created_at', 'asc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $reports = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $locations = Report::approvedActive()
            ->select('location')
            ->distinct()
            ->orderBy('location')
            ->pluck('location');

        return view('reports.browse', compact('reports', 'categories', 'locations'));
    }

    public function show(Report $report): View
    {
        $user = Auth::user();
        $canViewNonApproved = $user && (
            $user->isAdmin()
            || $report->user_id === $user->id
            || $report->claims()->where('user_id', $user->id)->exists()
        );

        if ($report->status !== Report::STATUS_APPROVED && ! $canViewNonApproved) {
            abort(404);
        }

        $report->load('category');

        $existingClaim = $user
            ? $report->claims()->where('user_id', $user->id)->latest()->first()
            : null;

        $isClaimable = $report->isClaimable();
        $isOwner = $user && $report->user_id === $user->id;

        return view('reports.show', compact('report', 'existingClaim', 'isClaimable', 'isOwner'));
    }

    public function createLost(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('reports.create-lost', compact('categories'));
    }

    public function storeLost(Request $request): RedirectResponse
    {
        $validated = $this->validateReport($request);

        try {
            $imagePath = $request->hasFile('image')
                ? MediaStorage::storeImage($request->file('image'), 'reports')
                : null;
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['image' => $e->getMessage()]);
        }

        Report::create([
            'user_id' => Auth::id(),
            'category_id' => $validated['category_id'],
            'type' => Report::TYPE_LOST,
            'item_name' => $validated['item_name'],
            'description' => $validated['description'],
            'brand' => $validated['brand'] ?? null,
            'color' => $validated['color'],
            'location' => $validated['location'],
            'report_date' => $validated['report_date'],
            'additional_details' => $validated['additional_details'] ?? null,
            'image' => $imagePath,
            'status' => Report::STATUS_PENDING,
        ]);

        return redirect()->route('reports.my')
            ->with('success', 'Your lost item report has been submitted and is pending administrator review.');
    }

    public function createFound(Request $request): View
    {
        $categories = Category::orderBy('name')->get();
        $matchedReport = null;

        if ($matchedId = $request->integer('matched_report')) {
            $matchedReport = Report::where('id', $matchedId)
                ->where('type', Report::TYPE_LOST)
                ->where('status', Report::STATUS_APPROVED)
                ->first();
        }

        return view('reports.create-found', compact('categories', 'matchedReport'));
    }

    public function storeFound(Request $request): RedirectResponse
    {
        $validated = $this->validateReport($request);

        try {
            $imagePath = $request->hasFile('image')
                ? MediaStorage::storeImage($request->file('image'), 'reports')
                : null;
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['image' => $e->getMessage()]);
        }

        Report::create([
            'user_id' => Auth::id(),
            'category_id' => $validated['category_id'],
            'type' => Report::TYPE_FOUND,
            'item_name' => $validated['item_name'],
            'description' => $validated['description'],
            'brand' => $validated['brand'] ?? null,
            'color' => $validated['color'],
            'location' => $validated['location'],
            'report_date' => $validated['report_date'],
            'additional_details' => $validated['additional_details'] ?? null,
            'image' => $imagePath,
            'status' => Report::STATUS_PENDING,
        ]);

        return redirect()->route('reports.my')
            ->with('success', 'Thank you! Your found item report has been submitted and is awaiting administrator approval.');
    }

    public function myReports(Request $request): View
    {
        $query = Auth::user()->reports()
            ->with('category')
            ->withCount('claims')
            ->latest();

        if (in_array($request->input('type'), [Report::TYPE_LOST, Report::TYPE_FOUND], true)) {
            $query->where('type', $request->input('type'));
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $reports = $query->paginate(10)->withQueryString();

        return view('reports.my-reports', compact('reports'));
    }

    public function edit(Report $report): View|RedirectResponse
    {
        abort_unless($report->user_id === Auth::id(), 403);

        if (in_array($report->status, [Report::STATUS_RETURNED, Report::STATUS_ARCHIVED], true)) {
            return redirect()->route('reports.my')
                ->with('error', 'Returned or archived reports can no longer be edited.');
        }

        $categories = Category::orderBy('name')->get();

        return view('reports.edit', compact('report', 'categories'));
    }

    public function update(Request $request, Report $report): RedirectResponse
    {
        abort_unless($report->user_id === Auth::id(), 403);

        if (in_array($report->status, [Report::STATUS_RETURNED, Report::STATUS_ARCHIVED], true)) {
            return redirect()->route('reports.my')
                ->with('error', 'Returned or archived reports can no longer be edited.');
        }

        $validated = $this->validateReport($request);

        $imagePath = $report->image;
        if ($request->hasFile('image')) {
            try {
                $newPath = MediaStorage::storeImage($request->file('image'), 'reports');
            } catch (RuntimeException $e) {
                return back()->withInput()->withErrors(['image' => $e->getMessage()]);
            }
            MediaStorage::deleteImage($report->image);
            $imagePath = $newPath;
        }

        $newStatus = $report->status === Report::STATUS_REJECTED
            ? Report::STATUS_PENDING
            : $report->status;

        $report->update([
            'category_id' => $validated['category_id'],
            'item_name' => $validated['item_name'],
            'description' => $validated['description'],
            'brand' => $validated['brand'] ?? null,
            'color' => $validated['color'],
            'location' => $validated['location'],
            'report_date' => $validated['report_date'],
            'additional_details' => $validated['additional_details'] ?? null,
            'image' => $imagePath,
            'status' => $newStatus,
        ]);

        return redirect()->route('reports.my')
            ->with('success', 'Report updated successfully.');
    }

    public function destroy(Report $report): RedirectResponse
    {
        abort_unless($report->user_id === Auth::id(), 403);

        if ($report->status === Report::STATUS_RETURNED || $report->hasApprovedClaim()) {
            return redirect()->route('reports.my')
                ->with('error', 'Reports with an approved claim or returned status cannot be deleted.');
        }

        MediaStorage::deleteImage($report->image);

        $report->delete();

        return redirect()->route('reports.my')
            ->with('success', 'Report deleted successfully.');
    }

    /**
     * Validate lost/found report fields consistently.
     *
     * @return array<string, mixed>
     */
    private function validateReport(Request $request): array
    {
        return $request->validate([
            'item_name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string', 'min:10', 'max:3000'],
            'brand' => ['nullable', 'string', 'max:100'],
            'color' => ['required', 'string', 'max:60'],
            'location' => ['required', 'string', 'max:150'],
            'report_date' => ['required', 'date', 'before_or_equal:today'],
            'additional_details' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);
    }
}
