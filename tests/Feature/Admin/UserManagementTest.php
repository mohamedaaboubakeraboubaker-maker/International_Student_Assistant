<?php

namespace Tests\Feature\Admin;

use App\Models\Assistant;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_user_management_index(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $student = User::factory()->create([
            'name' => 'Listed Student',
            'email' => 'student@example.com',
            'role' => User::ROLE_STUDENT,
        ]);

        Student::create([
            'user_id' => $student->id,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.users.index'));

        $response->assertOk();
        $response->assertSee('User Management');
        $response->assertSee('Listed Student');
        $response->assertSee('student@example.com');
    }

    public function test_admin_can_filter_users_by_role(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        User::factory()->create([
            'name' => 'Student Filter',
            'role' => User::ROLE_STUDENT,
        ]);

        User::factory()->create([
            'name' => 'Assistant Filter',
            'role' => User::ROLE_ASSISTANT,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.users.index', ['role' => User::ROLE_ASSISTANT]));

        $response->assertOk();
        $response->assertSee('Assistant Filter');
        $response->assertDontSee('Student Filter');
    }

    public function test_admin_can_view_user_details(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $assistantUser = User::factory()->create([
            'name' => 'Detailed Assistant',
            'email' => 'assistant@example.com',
            'role' => User::ROLE_ASSISTANT,
        ]);

        Assistant::create([
            'user_id' => $assistantUser->id,
            'specialization' => 'Admissions Guidance',
            'years_of_experience' => 3,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.users.show', $assistantUser));

        $response->assertOk();
        $response->assertSee('User Details');
        $response->assertSee('Detailed Assistant');
        $response->assertSee('Admissions Guidance');
    }

    public function test_student_cannot_access_admin_user_management_routes(): void
    {
        $student = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $response = $this->actingAs($student)->get(route('admin.users.index'));

        $response->assertForbidden();
    }
}
