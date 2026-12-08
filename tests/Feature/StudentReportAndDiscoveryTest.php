<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudentReportAndDiscoveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_submit_lost_and_found_reports_with_images(): void
    {
        Storage::fake('public');

        $student = User::factory()->create();
        $category = Category::create([
            'name' => 'Electronics & Gadgets',
            'description' => 'Devices',
            'icon' => 'bi-laptop',
        ]);

        $photo = UploadedFile::fake()->image('calculator.jpg', 400, 300);

        $this->actingAs($student)->post(route('reports.lost.store'), [
            'item_name' => 'TI-84 Graphing Calculator',
            'category_id' => $category->id,
            'brand' => 'Texas Instruments',
            'color' => 'Black',
            'location' => 'Math Wing Room 204',
            'report_date' => now()->subDay()->toDateString(),
            'description' => 'Lost after algebra quiz on the third row desk.',
            'additional_details' => 'Has blue name label underneath.',
            'image' => $photo,
        ])->assertRedirect(route('reports.my'));

        $lostReport = Report::where('item_name', 'TI-84 Graphing Calculator')->firstOrFail();
        $this->assertSame(Report::TYPE_LOST, $lostReport->type);
        $this->assertSame(Report::STATUS_PENDING, $lostReport->status);
        $this->assertNotNull($lostReport->image);
        Storage::disk('public')->assertExists($lostReport->image);

        $this->actingAs($student)->post(route('reports.found.store'), [
            'item_name' => 'Blue Hydro Flask',
            'category_id' => $category->id,
            'brand' => 'Hydro Flask',
            'color' => 'Blue',
            'location' => 'Cafeteria Table 4',
            'report_date' => now()->toDateString(),
            'description' => 'Found standing near the water dispenser at lunch.',
        ])->assertRedirect(route('reports.my'));

        $this->assertDatabaseHas('reports', [
            'item_name' => 'Blue Hydro Flask',
            'type' => Report::TYPE_FOUND,
            'status' => Report::STATUS_PENDING,
            'user_id' => $student->id,
        ]);
    }

    public function test_browse_catalog_shows_only_approved_active_reports_and_filters(): void
    {
        $student = User::factory()->create();
        $catA = Category::create(['name' => 'Books', 'icon' => 'bi-book']);
        $catB = Category::create(['name' => 'Bags', 'icon' => 'bi-backpack']);

        Report::create([
            'user_id' => $student->id,
            'category_id' => $catA->id,
            'type' => Report::TYPE_FOUND,
            'item_name' => 'Approved Calculus Textbook',
            'description' => 'Found in library reading room.',
            'color' => 'Blue',
            'location' => 'Library',
            'report_date' => now()->toDateString(),
            'status' => Report::STATUS_APPROVED,
        ]);

        Report::create([
            'user_id' => $student->id,
            'category_id' => $catB->id,
            'type' => Report::TYPE_LOST,
            'item_name' => 'Pending Secret Backpack',
            'description' => 'Should not appear in public catalog yet.',
            'color' => 'Red',
            'location' => 'Gym',
            'report_date' => now()->toDateString(),
            'status' => Report::STATUS_PENDING,
        ]);

        $response = $this->actingAs($student)->get(route('items.browse'));
        $response->assertStatus(200);
        $response->assertSee('Approved Calculus Textbook');
        $response->assertDontSee('Pending Secret Backpack');

        // Filter by keyword (case-insensitive) and type
        $filtered = $this->actingAs($student)->get(route('items.browse', [
            'search' => 'calculus',
            'type' => 'FOUND',
            'category' => $catA->id,
        ]));
        $filtered->assertSee('Approved Calculus Textbook');
    }

    public function test_student_cannot_edit_or_delete_another_students_report(): void
    {
        $owner = User::factory()->create();
        $otherStudent = User::factory()->create();
        $category = Category::create(['name' => 'Keys', 'icon' => 'bi-key']);

        $report = Report::create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'type' => Report::TYPE_LOST,
            'item_name' => 'Locker Key #44',
            'description' => 'Lost near lockers.',
            'color' => 'Silver',
            'location' => 'Hallway B',
            'report_date' => now()->toDateString(),
            'status' => Report::STATUS_PENDING,
        ]);

        $this->actingAs($otherStudent)->get(route('reports.edit', $report))->assertStatus(403);
        $this->actingAs($otherStudent)->delete(route('reports.destroy', $report))->assertStatus(403);

        // Owner can delete their own pending report
        $this->actingAs($owner)->delete(route('reports.destroy', $report))->assertRedirect(route('reports.my'));
        $this->assertDatabaseMissing('reports', ['id' => $report->id]);
    }

    public function test_item_details_hides_private_reporter_info_and_internal_admin_notes(): void
    {
        $owner = User::factory()->create([
            'email' => 'secret-owner@student.sch.id',
            'student_id' => 'SECRET_NIS_999',
        ]);
        $viewer = User::factory()->create();
        $category = Category::create(['name' => 'Watches', 'icon' => 'bi-smartwatch']);

        $report = Report::create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'type' => Report::TYPE_FOUND,
            'item_name' => 'Silver Wristwatch',
            'description' => 'Found near library stairs.',
            'color' => 'Silver',
            'location' => 'Main Library',
            'report_date' => now()->toDateString(),
            'status' => Report::STATUS_APPROVED,
            'admin_note' => 'INTERNAL_ADMIN_SECRET_NOTE',
        ]);

        $response = $this->actingAs($viewer)->get(route('items.show', $report));
        $response->assertStatus(200);
        $response->assertSee('Silver Wristwatch');
        $response->assertSee('Claim This Item');
        $response->assertDontSee('secret-owner@student.sch.id');
        $response->assertDontSee('SECRET_NIS_999');
        $response->assertDontSee('INTERNAL_ADMIN_SECRET_NOTE');
    }

    public function test_all_student_pages_render_successfully(): void
    {
        $student = User::factory()->create();
        $other = User::factory()->create();
        $category = Category::create(['name' => 'Electronics', 'icon' => 'bi-laptop']);

        $ownReport = Report::create([
            'user_id' => $student->id,
            'category_id' => $category->id,
            'type' => Report::TYPE_LOST,
            'item_name' => 'Own Lost Tablet',
            'description' => 'Lost in study hall.',
            'color' => 'Gray',
            'location' => 'Study Hall',
            'report_date' => now()->toDateString(),
            'status' => Report::STATUS_PENDING,
        ]);

        $foundReport = Report::create([
            'user_id' => $other->id,
            'category_id' => $category->id,
            'type' => Report::TYPE_FOUND,
            'item_name' => 'Found USB Drive',
            'description' => 'Found in Lab 1.',
            'color' => 'Black',
            'location' => 'Lab 1',
            'report_date' => now()->toDateString(),
            'status' => Report::STATUS_APPROVED,
        ]);

        $this->actingAs($student)->get(route('student.dashboard'))->assertStatus(200);
        $this->actingAs($student)->get(route('reports.lost.create'))->assertStatus(200);
        $this->actingAs($student)->get(route('reports.found.create'))->assertStatus(200);
        $this->actingAs($student)->get(route('reports.my'))->assertStatus(200)->assertSee('Own Lost Tablet');
        $this->actingAs($student)->get(route('reports.edit', $ownReport))->assertStatus(200);
        $this->actingAs($student)->get(route('claims.create', $foundReport))->assertStatus(200);
        $this->actingAs($student)->get(route('claims.my'))->assertStatus(200);
        $this->actingAs($student)->get(route('notifications.index'))->assertStatus(200);
        $this->actingAs($student)->get(route('profile.edit'))->assertStatus(200);
    }
}
