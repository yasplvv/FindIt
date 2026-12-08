<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Notification;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ClaimAndNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_claim_submission_single_approval_and_notifications_flow(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $finder = User::factory()->create();
        $claimant1 = User::factory()->create();
        $claimant2 = User::factory()->create();
        $category = Category::create(['name' => 'Wallets', 'icon' => 'bi-wallet2']);

        $foundReport = Report::create([
            'user_id' => $finder->id,
            'category_id' => $category->id,
            'type' => Report::TYPE_FOUND,
            'item_name' => 'Black Leather Wallet',
            'description' => 'Found near canteen.',
            'color' => 'Black',
            'location' => 'Canteen',
            'report_date' => now()->toDateString(),
            'status' => Report::STATUS_APPROVED,
        ]);

        // Finder cannot claim their own found report
        $this->actingAs($finder)->post(route('claims.store', $foundReport), [
            'explanation' => 'Trying to claim own report.',
            'verification_details' => 'Own report test details.',
        ])->assertRedirect(route('items.show', $foundReport));
        $this->assertDatabaseCount('claims', 0);

        // Claimant 1 submits claim with supporting image
        $proofImage = UploadedFile::fake()->image('receipt.png', 300, 300);
        $this->actingAs($claimant1)->post(route('claims.store', $foundReport), [
            'explanation' => 'Dropped my wallet while paying for lunch.',
            'verification_details' => 'Has my library barcode sticker inside and a silver transit pass.',
            'supporting_image' => $proofImage,
        ])->assertRedirect(route('claims.my'));

        // Claimant 2 also submits a competing claim
        $this->actingAs($claimant2)->post(route('claims.store', $foundReport), [
            'explanation' => 'Maybe this is my lost wallet.',
            'verification_details' => 'Plain black wallet with cash.',
        ])->assertRedirect(route('claims.my'));

        $claim1 = Claim::where('user_id', $claimant1->id)->firstOrFail();
        $claim2 = Claim::where('user_id', $claimant2->id)->firstOrFail();

        Storage::disk('public')->assertExists($claim1->supporting_image);

        // Admin approves claim 1 -> claim 2 auto-rejected, notifications sent
        $this->actingAs($admin)->patch(route('admin.claims.approve', $claim1), [
            'admin_note' => 'Verified library barcode match.',
        ])->assertSessionHas('success');

        $this->assertSame(Claim::STATUS_APPROVED, $claim1->fresh()->status);
        $this->assertSame(Claim::STATUS_REJECTED, $claim2->fresh()->status);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $claimant1->id,
            'type' => Notification::TYPE_CLAIM_APPROVED,
            'related_claim_id' => $claim1->id,
        ]);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $claimant2->id,
            'type' => Notification::TYPE_CLAIM_REJECTED,
            'related_claim_id' => $claim2->id,
        ]);

        // Another student cannot claim an item with an approved claim
        $claimant3 = User::factory()->create();
        $this->actingAs($claimant3)->post(route('claims.store', $foundReport), [
            'explanation' => 'Late claim attempt.',
            'verification_details' => 'Should be blocked.',
        ])->assertRedirect(route('items.show', $foundReport));
        $this->assertDatabaseCount('claims', 2);

        // Admin marks item as returned -> sends item_returned notification
        $this->actingAs($admin)->patch(route('admin.reports.return', $foundReport))
            ->assertSessionHas('success');

        $this->assertSame(Report::STATUS_RETURNED, $foundReport->fresh()->status);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $claimant1->id,
            'type' => Notification::TYPE_ITEM_RETURNED,
            'related_report_id' => $foundReport->id,
        ]);

        // Student marks all notifications read
        $this->actingAs($claimant1)->patch(route('notifications.read-all'))
            ->assertSessionHas('success');
        $this->assertSame(0, $claimant1->unreadNotifications()->count());
    }
}
