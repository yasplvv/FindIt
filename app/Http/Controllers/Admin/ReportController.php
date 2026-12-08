<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Claim;
use App\Models\Notification;
use App\Models\Report;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use RuntimeException;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $query = Report::with(['user', 'category'])->withCount('claims')->latest();

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->whereLike('item_name', "%{$search}%")
                    ->orWhereLike('location', "%{$search}%")
                    ->orWhereLike('brand', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->whereLike('name', "%{$search}%"));
            });
        }

        if (in_array($request->input('type'), [Report::TYPE_LOST, Report::TYPE_FOUND], true)) {
            $query->where('type', $request->input('type'));
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($categoryId = $request->input('category')) {
            $query->where('category_id', $categoryId);
        }

        $reports = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('admin.reports.index', compact('reports', 'categories'));
    }

    public function show(Report $report): View
    {
        $report->load(['user', 'category', 'approver', 'claims.user', 'claims.reviewer']);

        return view('admin.reports.show', compact('report'));
    }

    public function edit(Report $report): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.reports.edit', compact('report', 'categories'));
    }

    public function update(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'item_name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'type' => ['required', 'in:LOST,FOUND'],
            'description' => ['required', 'string', 'min:10', 'max:3000'],
            'brand' => ['nullable', 'string', 'max:100'],
            'color' => ['required', 'string', 'max:60'],
            'location' => ['required', 'string', 'max:150'],
            'report_date' => ['required', 'date'],
            'additional_details' => ['nullable', 'string', 'max:2000'],
            'admin_note' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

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

        $report->update([
            'category_id' => $validated['category_id'],
            'type' => $validated['type'],
            'item_name' => $validated['item_name'],
            'description' => $validated['description'],
            'brand' => $validated['brand'] ?? null,
            'color' => $validated['color'],
            'location' => $validated['location'],
            'report_date' => $validated['report_date'],
            'additional_details' => $validated['additional_details'] ?? null,
            'admin_note' => $validated['admin_note'] ?? null,
            'image' => $imagePath,
        ]);

        ActivityLog::record(
            Auth::id(),
            'REPORT_UPDATED',
            "Updated details for report #{$report->id} ({$report->item_name})."
        );

        return redirect()->route('admin.reports.show', $report)
            ->with('success', 'Report information updated successfully.');
    }

    public function approve(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $report->update([
            'status' => Report::STATUS_APPROVED,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'admin_note' => $validated['admin_note'] ?? $report->admin_note,
        ]);

        Notification::create([
            'user_id' => $report->user_id,
            'title' => 'Report Approved',
            'message' => "Your {$report->type} report for \"{$report->item_name}\" has been approved and is now visible in the catalog.",
            'type' => Notification::TYPE_REPORT_APPROVED,
            'related_report_id' => $report->id,
        ]);

        ActivityLog::record(
            Auth::id(),
            'REPORT_APPROVED',
            "Approved {$report->type} report \"{$report->item_name}\" (#{$report->id})."
        );

        return back()->with('success', "Report \"{$report->item_name}\" has been approved.");
    }

    public function reject(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $report->update([
            'status' => Report::STATUS_REJECTED,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'admin_note' => $validated['admin_note'] ?? $report->admin_note,
        ]);

        Notification::create([
            'user_id' => $report->user_id,
            'title' => 'Report Rejected',
            'message' => "Your {$report->type} report for \"{$report->item_name}\" was not approved. Please review your report details or contact Student Affairs.",
            'type' => Notification::TYPE_REPORT_REJECTED,
            'related_report_id' => $report->id,
        ]);

        ActivityLog::record(
            Auth::id(),
            'REPORT_REJECTED',
            "Rejected {$report->type} report \"{$report->item_name}\" (#{$report->id})."
        );

        return back()->with('success', "Report \"{$report->item_name}\" has been rejected.");
    }

    public function markReturned(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $report->update([
            'status' => Report::STATUS_RETURNED,
            'admin_note' => $validated['admin_note'] ?? $report->admin_note,
        ]);

        Notification::create([
            'user_id' => $report->user_id,
            'title' => 'Item Marked as Returned',
            'message' => "The item \"{$report->item_name}\" from your report has been marked as returned.",
            'type' => Notification::TYPE_ITEM_RETURNED,
            'related_report_id' => $report->id,
        ]);

        $approvedClaim = $report->claims()->where('status', Claim::STATUS_APPROVED)->first();
        if ($approvedClaim && $approvedClaim->user_id !== $report->user_id) {
            Notification::create([
                'user_id' => $approvedClaim->user_id,
                'title' => 'Item Handover Completed',
                'message' => "\"{$report->item_name}\" has been officially marked as returned after handover.",
                'type' => Notification::TYPE_ITEM_RETURNED,
                'related_report_id' => $report->id,
                'related_claim_id' => $approvedClaim->id,
            ]);
        }

        ActivityLog::record(
            Auth::id(),
            'REPORT_RETURNED',
            "Marked item \"{$report->item_name}\" (#{$report->id}) as RETURNED."
        );

        return back()->with('success', "Item \"{$report->item_name}\" has been marked as returned.");
    }

    public function archive(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $report->update([
            'status' => Report::STATUS_ARCHIVED,
            'admin_note' => $validated['admin_note'] ?? $report->admin_note,
        ]);

        ActivityLog::record(
            Auth::id(),
            'REPORT_ARCHIVED',
            "Archived report \"{$report->item_name}\" (#{$report->id})."
        );

        return back()->with('success', "Report \"{$report->item_name}\" has been archived.");
    }
}
