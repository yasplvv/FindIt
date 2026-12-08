<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Report;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use RuntimeException;

class ClaimController extends Controller
{
    public function create(Report $report): View|RedirectResponse
    {
        if ($redirect = $this->ensureClaimable($report)) {
            return $redirect;
        }

        $report->load('category');

        return view('claims.create', compact('report'));
    }

    public function store(Request $request, Report $report): RedirectResponse
    {
        if ($redirect = $this->ensureClaimable($report)) {
            return $redirect;
        }

        $validated = $request->validate([
            'explanation' => ['required', 'string', 'min:10', 'max:2000'],
            'verification_details' => ['required', 'string', 'min:10', 'max:2000'],
            'supporting_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $imagePath = null;
        if ($request->hasFile('supporting_image')) {
            try {
                $imagePath = MediaStorage::storeImage($request->file('supporting_image'), 'claims');
            } catch (RuntimeException $e) {
                return back()->withInput()->withErrors(['supporting_image' => $e->getMessage()]);
            }
        }

        Claim::create([
            'report_id' => $report->id,
            'user_id' => Auth::id(),
            'explanation' => $validated['explanation'],
            'verification_details' => $validated['verification_details'],
            'supporting_image' => $imagePath,
            'status' => Claim::STATUS_PENDING,
        ]);

        return redirect()->route('claims.my')
            ->with('success', 'Your ownership claim has been submitted for administrator verification.');
    }

    public function myClaims(): View
    {
        $claims = Auth::user()->claims()
            ->with(['report.category'])
            ->latest()
            ->paginate(10);

        return view('claims.my-claims', compact('claims'));
    }

    private function ensureClaimable(Report $report): ?RedirectResponse
    {
        if ($report->type !== Report::TYPE_FOUND || $report->status !== Report::STATUS_APPROVED) {
            return redirect()->route('items.browse')
                ->with('error', 'Only active approved found items can be claimed.');
        }

        if ($report->user_id === Auth::id()) {
            return redirect()->route('items.show', $report)
                ->with('error', 'You cannot submit an ownership claim on a found report you submitted yourself.');
        }

        if ($report->hasApprovedClaim()) {
            return redirect()->route('items.show', $report)
                ->with('error', 'This item already has an approved claim and cannot be claimed again.');
        }

        $alreadyPending = $report->claims()
            ->where('user_id', Auth::id())
            ->whereIn('status', [Claim::STATUS_PENDING, Claim::STATUS_APPROVED])
            ->exists();

        if ($alreadyPending) {
            return redirect()->route('claims.my')
                ->with('error', 'You already have an active claim for this item.');
        }

        return null;
    }
}
