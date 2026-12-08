<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_register_with_unique_email_and_student_id(): void
    {
        $response = $this->post('/register', [
            'name' => 'Rafi Akbar',
            'student_id' => '20269901',
            'email' => 'rafi@student.sch.id',
            'class_name' => '11-IPA-3',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirect(route('student.dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'rafi@student.sch.id')->firstOrFail();
        $this->assertSame(User::ROLE_STUDENT, $user->role);
        $this->assertTrue(Hash::check('Password123!', $user->password));

        // Duplicate email and student_id should fail validation
        $this->post('/logout');
        $dupResponse = $this->post('/register', [
            'name' => 'Duplicate User',
            'student_id' => '20269901',
            'email' => 'rafi@student.sch.id',
            'class_name' => '11-IPA-3',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $dupResponse->assertSessionHasErrors(['student_id', 'email']);
    }

    public function test_admin_and_student_redirect_to_respective_dashboards(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@test.sch.id',
            'password' => Hash::make('AdminPass123!'),
        ]);

        $student = User::factory()->create([
            'email' => 'student@test.sch.id',
            'password' => Hash::make('StudentPass123!'),
        ]);

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'AdminPass123!',
        ])->assertRedirect(route('admin.dashboard'));

        $this->post('/logout');

        $this->post('/login', [
            'email' => $student->email,
            'password' => 'StudentPass123!',
        ])->assertRedirect(route('student.dashboard'));
    }

    public function test_deactivated_user_cannot_log_in(): void
    {
        $student = User::factory()->inactive()->create([
            'email' => 'inactive@test.sch.id',
            'password' => Hash::make('StudentPass123!'),
        ]);

        $response = $this->post('/login', [
            'email' => $student->email,
            'password' => 'StudentPass123!',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_student_cannot_access_admin_routes(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)->get(route('admin.dashboard'))->assertStatus(403);
        $this->actingAs($student)->get(route('admin.users.index'))->assertStatus(403);
        $this->actingAs($student)->get(route('admin.reports.index'))->assertStatus(403);
        $this->actingAs($student)->get(route('admin.claims.index'))->assertStatus(403);
        $this->actingAs($student)->get(route('admin.categories.index'))->assertStatus(403);
        $this->actingAs($student)->get(route('admin.activity-logs.index'))->assertStatus(403);
    }

    public function test_student_can_update_profile_and_password(): void
    {
        $student = User::factory()->create([
            'password' => Hash::make('OldPass123!'),
        ]);

        $this->actingAs($student)->put(route('profile.update'), [
            'name' => 'Updated Student Name',
            'student_id' => '20268888',
            'email' => 'updated@student.sch.id',
            'class_name' => '12-IPA-2',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'name' => 'Updated Student Name',
            'student_id' => '20268888',
            'email' => 'updated@student.sch.id',
        ]);

        $this->actingAs($student)->put(route('profile.password'), [
            'current_password' => 'OldPass123!',
            'password' => 'NewPass123!',
            'password_confirmation' => 'NewPass123!',
        ])->assertSessionHas('success');

        $this->assertTrue(Hash::check('NewPass123!', $student->fresh()->password));
    }
}
