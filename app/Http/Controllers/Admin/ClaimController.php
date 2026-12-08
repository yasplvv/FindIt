<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Claim;
use App\Models\Notification;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ClaimController extends Controller
{
    public function index(Request $request): View
    {
        $query = Claim::with(['user', 'report.category', 'reviewer'])->latest();

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->whereLike('explanation', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->whereLike('name', "%{$search}%")
                        ->orWhereLike('student_id', "%{$search}%"))
                    ->orWhereHas('report', fn ($r) => $r->whereLike('item_name', "%{$search}%"));
            });
        }

        if (in_array($request->input('status'), [Claim::STATUS_PENDING, Claim::STATUS_APPROVED, Claim::STATUS_REJECTED], true)) {
            $query->where('status', $request->input('status'));
        }

        $claims = $query->paginate(12)->withQueryString();

        return view('admin.claims.index', compact('claims'));
    }

    public function show(Claim $claim): View
    {
        $claim->load(['user', 'report.category', 'report.user', 'reviewer']);
        $otherClaims = Claim::with('user')
            ->where('report_id', $claim->report_id)
            ->where('id', '!=', $claim->id)
            ->latest()
            ->get();

        return view('admin.claims.show', compact('claim', 'otherClaims'));
    }

    public function approve(Request $request, Claim $claim): RedirectResponse
    {
        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $errorMessage = null;

        DB::transaction(function () use ($claim, $validated, &$errorMessage) {
            $lockedReport = Report::where('id', $claim->report_id)->lockForUpdate()->first();
            $lockedClaim = Claim::where('id', $claim->id)->lockForUpdate()->first();

            if (! $lockedReport || $lockedReport->type !== Report::TYPE_FOUND) {
                $errorMessage = 'Claims can only be approved for found item reports.';

                return;
            }

            if (in_array($lockedReport->status, [Report::STATUS_RETURNED, Report::STATUS_ARCHIVED, Report::STATUS_REJECTED], true)) {
                $errorMessage = 'This item is no longer active for claim approval.';

                return;
            }

            if ($lockedReport->status !== Report::STATUS_APPROVED) {
                $errorMessage = 'The item report must be approved before approving a claim.';

                return;
            }

            $existingApproved = Claim::where('report_id', $lockedReport->id)
                ->where('status', Claim::STATUS_APPROVED)
                ->where('id', '!=', $lockedClaim->id)
                ->exists();

            if ($existingApproved) {
                $errorMessage = 'Another claim has already been approved for this item.';

                return;
            }

            $lockedClaim->update([
                'status' => Claim::STATUS_APPROVED,
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
                'admin_note' => $validated['admin_note'] ?? $lockedClaim->admin_note,
            ]);

            Notification::create([
                'user_id' => $lockedClaim->user_id,
                'title' => 'Ownership Claim Approved',
                'message' => "Your claim for \"{$lockedReport->item_name}\" has been approved! Please visit Student Affairs to complete handover.",
                'type' => Notification::TYPE_CLAIM_APPROVED,
                'related_report_id' => $lockedReport->id,
                'related_claim_id' => $lockedClaim->id,
            ]);

            // Automatically reject competing pending claims on the same report
            $competingClaims = Claim::where('report_id', $lockedReport->id)
                ->where('id', '!=', $lockedClaim->id)
                ->where('status', Claim::STATUS_PENDING)
                ->get();

            foreach ($competingClaims as $competing) {
                $competing->update([
                    'status' => Claim::STATUS_REJECTED,
                    'reviewed_by' => Auth::id(),
                    'reviewed_at' => now(),
                    'admin_note' => 'Automatically rejected because another claim was verified and approved.',
                ]);

                Notification::create([
                    'user_id' => $competing->user_id,
                    'title' => 'Ownership Claim Rejected',
                    'message' => "Your claim for \"{$lockedReport->item_name}\" could not be approved because ownership was verified for another claimant.",
                    'type' => Notification::TYPE_CLAIM_REJECTED,
                    'related_report_id' => $lockedReport->id,
                    'related_claim_id' => $competing->id,
                ]);
            }

            ActivityLog::record(
                Auth::id(),
                'CLAIM_APPROVED',
                "Approved claim #{$lockedClaim->id} for item \"{$lockedReport->item_name}\"."
            );
        });

        if ($errorMessage) {
            return back()->with('error', $errorMessage);
        }

        return back()->with('success', 'Claim approved successfully. You can mark the item as returned once handover is complete.');
    }

    public function reject(Request $request, Claim $claim): RedirectResponse
    {
        if ($claim->status === Claim::STATUS_APPROVED) {
            return back()->with('error', 'An already approved claim cannot be rejected directly.');
        }

        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $claim->load('report');

        $claim->update([
            'status' => Claim::STATUS_REJECTED,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
            'admin_note' => $validated['admin_note'] ?? $claim->admin_note,
        ]);

        Notification::create([
            'user_id' => $claim->user_id,
            'title' => 'Ownership Claim Rejected',
            'message' => "Your ownership claim for \"{$claim->report->item_name}\" was not approved due to insufficient or mismatched verification details.",
            'type' => Notification::TYPE_CLAIM_REJECTED,
            'related_report_id' => $claim->report_id,
            'related_claim_id' => $claim->id,
        ]);

        ActivityLog::record(
            Auth::id(),
            'CLAIM_REJECTED',
            "Rejected claim #{$claim->id} for item \"{$claim->report->item_name}\"."
        );

        return back()->with('success', 'Claim has been rejected and the student has been notified.');
    }

    public function updateNote(Request $request, Claim $claim): RedirectResponse
    {
        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $claim->update([
            'admin_note' => $validated['admin_note'] ?? null,
        ]);

        ActivityLog::record(
            Auth::id(),
            'CLAIM_NOTE_UPDATED',
            "Updated internal verification note on claim #{$claim->id}."
        );

        return back()->with('success', 'Internal verification note saved.');
    }
}
