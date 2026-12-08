<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Claim;
use App\Models\Notification;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Seeder;

class ClaimAndNotificationSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();
        $students = User::where('role', User::ROLE_STUDENT)->get();

        if ($students->count() < 4) {
            return;
        }

        // 1. Pending claims on approved FOUND reports
        $calculator = Report::where('item_name', 'Casio Scientific Calculator FX-991EX')->first();
        if ($calculator) {
            $claimant = $students->firstWhere('id', '!=', $calculator->user_id) ?? $students[1];
            $claim1 = Claim::updateOrCreate(
                ['report_id' => $calculator->id, 'user_id' => $claimant->id],
                [
                    'explanation' => 'I left my FX-991EX calculator on the back desk of Physics Lab 2 during 4th period.',
                    'verification_details' => 'It has a small blue triangle sticker on the inside of the slide-on cover and my initials written in pencil near the battery compartment.',
                    'status' => Claim::STATUS_PENDING,
                ]
            );

            Notification::updateOrCreate(
                ['user_id' => $calculator->user_id, 'related_report_id' => $calculator->id, 'type' => Notification::TYPE_REPORT_APPROVED],
                [
                    'title' => 'Found Report Approved',
                    'message' => 'Your found report for "Casio Scientific Calculator FX-991EX" has been approved and published.',
                    'is_read' => false,
                ]
            );
        }

        $tumbler = Report::where('item_name', 'Hydro Flask Insulated Tumbler 32oz')->first();
        if ($tumbler) {
            $claimant = $students->where('id', '!=', $tumbler->user_id)->values()->get(1) ?? $students[2];
            Claim::updateOrCreate(
                ['report_id' => $tumbler->id, 'user_id' => $claimant->id],
                [
                    'explanation' => 'I sat on the bench outside the gym right after basketball practice and forgot my tumbler.',
                    'verification_details' => 'Navy blue 32oz Hydro Flask with a minor scratch/dent on the bottom-right rim and a black paracord handle.',
                    'status' => Claim::STATUS_PENDING,
                ]
            );
        }

        // 2. Approved claims on RETURNED items
        $stylus = Report::where('item_name', 'iPad Stylus Pencil (2nd Gen)')->first();
        if ($stylus) {
            $claimant = $students->firstWhere('id', '!=', $stylus->user_id) ?? $students[0];
            $approvedClaim = Claim::updateOrCreate(
                ['report_id' => $stylus->id, 'user_id' => $claimant->id],
                [
                    'explanation' => 'Used this stylus during the afternoon digital illustration workshop in Art Studio 1.',
                    'verification_details' => 'Engraved initials match my student ID card and paired automatically with my iPad in front of admin.',
                    'status' => Claim::STATUS_APPROVED,
                    'reviewed_by' => $admin?->id,
                    'reviewed_at' => now()->subDays(24),
                    'admin_note' => 'Ownership confirmed via Bluetooth pairing and engraving match.',
                ]
            );

            Notification::updateOrCreate(
                ['user_id' => $claimant->id, 'related_claim_id' => $approvedClaim->id, 'type' => Notification::TYPE_CLAIM_APPROVED],
                [
                    'title' => 'Ownership Claim Approved',
                    'message' => 'Your claim for "iPad Stylus Pencil (2nd Gen)" was approved. Please collect your item at Student Affairs.',
                    'related_report_id' => $stylus->id,
                    'is_read' => true,
                ]
            );

            Notification::updateOrCreate(
                ['user_id' => $claimant->id, 'related_report_id' => $stylus->id, 'type' => Notification::TYPE_ITEM_RETURNED],
                [
                    'title' => 'Item Marked as Returned',
                    'message' => '"iPad Stylus Pencil (2nd Gen)" has been handed over and marked as returned.',
                    'related_claim_id' => $approvedClaim->id,
                    'is_read' => false,
                ]
            );
        }

        $sleeve = Report::where('item_name', 'Padded Laptop Sleeve 14-inch')->first();
        if ($sleeve) {
            $claimant = $students->where('id', '!=', $sleeve->user_id)->values()->get(2) ?? $students[3];
            $approvedClaim2 = Claim::updateOrCreate(
                ['report_id' => $sleeve->id, 'user_id' => $claimant->id],
                [
                    'explanation' => 'Left my charcoal laptop sleeve after the Multimedia Seminar presentation.',
                    'verification_details' => 'Front pocket holds a Logitech Pebble wireless mouse and a silver USB-C dongle.',
                    'status' => Claim::STATUS_APPROVED,
                    'reviewed_by' => $admin?->id,
                    'reviewed_at' => now()->subDays(39),
                    'admin_note' => 'Verified front pocket contents at handover desk.',
                ]
            );
        }

        // 3. Rejected claim sample
        $wallet = Report::where('item_name', 'Leather Card Holder Wallet')->first();
        if ($wallet) {
            $claimant = $students->where('id', '!=', $wallet->user_id)->last();
            $rejectedClaim = Claim::updateOrCreate(
                ['report_id' => $wallet->id, 'user_id' => $claimant->id],
                [
                    'explanation' => 'I think I lost my brown wallet near the cafeteria earlier this week.',
                    'verification_details' => 'Brown leather wallet with two cards inside.',
                    'status' => Claim::STATUS_REJECTED,
                    'reviewed_by' => $admin?->id,
                    'reviewed_at' => now()->subDays(3),
                    'admin_note' => 'Brand and transit card details did not match the item in custody.',
                ]
            );

            Notification::updateOrCreate(
                ['user_id' => $claimant->id, 'related_claim_id' => $rejectedClaim->id, 'type' => Notification::TYPE_CLAIM_REJECTED],
                [
                    'title' => 'Ownership Claim Rejected',
                    'message' => 'Your ownership claim for "Leather Card Holder Wallet" could not be verified.',
                    'related_report_id' => $wallet->id,
                    'is_read' => false,
                ]
            );
        }

        // 4. Activity Logs
        if ($admin && ActivityLog::count() === 0) {
            ActivityLog::record($admin->id, 'REPORT_APPROVED', 'Approved found report "Casio Scientific Calculator FX-991EX".');
            ActivityLog::record($admin->id, 'REPORT_APPROVED', 'Approved lost report "Wireless Earbuds Charging Case".');
            ActivityLog::record($admin->id, 'CLAIM_APPROVED', 'Approved ownership claim for "iPad Stylus Pencil (2nd Gen)".');
            ActivityLog::record($admin->id, 'REPORT_RETURNED', 'Marked "iPad Stylus Pencil (2nd Gen)" as returned after student handover.');
            ActivityLog::record($admin->id, 'CLAIM_REJECTED', 'Rejected unverified claim on "Leather Card Holder Wallet".');
            ActivityLog::record($admin->id, 'REPORT_REJECTED', 'Rejected incomplete report "Unspecified Black Pen".');
        }
    }
}
