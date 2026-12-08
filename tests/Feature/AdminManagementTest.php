<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Notification;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_dashboard_and_moderate_reports(): void
    {
        $admin = User::factory()->admin()->create();
        $student = User::factory()->create();
        $category = Category::create(['name' => 'Stationery', 'icon' => 'bi-pencil']);

        $report = Report::create([
            'user_id' => $student->id,
            'category_id' => $category->id,
            'type' => Report::TYPE_LOST,
            'item_name' => 'Silver Fountain Pen',
            'description' => 'Lost in English classroom.',
            'color' => 'Silver',
            'location' => 'Room 12-B',
            'report_date' => now()->toDateString(),
            'status' => Report::STATUS_PENDING,
        ]);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Monthly Report Statistics')
            ->assertSee('Silver Fountain Pen');

        $this->actingAs($admin)->patch(route('admin.reports.approve', $report), [
            'admin_note' => 'Approved for catalog.',
        ])->assertSessionHas('success');

        $this->assertSame(Report::STATUS_APPROVED, $report->fresh()->status);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $student->id,
            'type' => Notification::TYPE_REPORT_APPROVED,
            'related_report_id' => $report->id,
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'action' => 'REPORT_APPROVED',
        ]);
    }

    public function test_admin_can_manage_categories_and_cannot_delete_used_category(): void
    {
        $admin = User::factory()->admin()->create();
        $student = User::factory()->create();

        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Musical Instruments',
            'icon' => 'bi-music-note',
            'description' => 'Guitars, flutes, tuners.',
        ])->assertSessionHas('success');

        $unusedCat = Category::where('name', 'Musical Instruments')->firstOrFail();

        $usedCat = Category::create(['name' => 'Electronics', 'icon' => 'bi-laptop']);
        Report::create([
            'user_id' => $student->id,
            'category_id' => $usedCat->id,
            'type' => Report::TYPE_FOUND,
            'item_name' => 'USB Mouse',
            'description' => 'Found in lab.',
            'color' => 'Black',
            'location' => 'Lab 1',
            'report_date' => now()->toDateString(),
            'status' => Report::STATUS_APPROVED,
        ]);

        // Used category cannot be deleted
        $this->actingAs($admin)->delete(route('admin.categories.destroy', $usedCat))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $usedCat->id]);

        // Unused category can be deleted
        $this->actingAs($admin)->delete(route('admin.categories.destroy', $unusedCat))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('categories', ['id' => $unusedCat->id]);
    }

    public function test_admin_can_manage_users_and_cannot_deactivate_self(): void
    {
        $admin = User::factory()->admin()->create();
        $student = User::factory()->create(['is_active' => true]);

        $this->actingAs($admin)->patch(route('admin.users.toggle-status', $student))
            ->assertSessionHas('success');
        $this->assertFalse($student->fresh()->is_active);

        $this->actingAs($admin)->patch(route('admin.users.toggle-status', $admin))
            ->assertSessionHas('error');
        $this->assertTrue($admin->fresh()->is_active);

        $this->assertTrue(ActivityLog::where('action', 'USER_DEACTIVATED')->exists());
    }

    public function test_all_admin_management_pages_render_successfully(): void
    {
        $admin = User::factory()->admin()->create();
        $student = User::factory()->create();
        $claimant = User::factory()->create();
        $category = Category::create(['name' => 'Bags', 'icon' => 'bi-backpack']);

        $report = Report::create([
            'user_id' => $student->id,
            'category_id' => $category->id,
            'type' => Report::TYPE_FOUND,
            'item_name' => 'Blue Backpack',
            'description' => 'Found in auditorium.',
            'color' => 'Blue',
            'location' => 'Auditorium',
            'report_date' => now()->toDateString(),
            'status' => Report::STATUS_APPROVED,
        ]);

        $claim = \App\Models\Claim::create([
            'report_id' => $report->id,
            'user_id' => $claimant->id,
            'explanation' => 'Lost after morning assembly.',
            'verification_details' => 'Has math workbook inside.',
            'status' => \App\Models\Claim::STATUS_PENDING,
        ]);

        $this->actingAs($admin)->get(route('admin.users.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.users.edit', $student))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.reports.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.reports.show', $report))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.reports.edit', $report))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.claims.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.claims.show', $claim))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.categories.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.activity-logs.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.profile.edit'))->assertStatus(200);
    }
}
