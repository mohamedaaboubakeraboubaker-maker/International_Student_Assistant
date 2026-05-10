<?php

namespace Tests\Feature\Admin;

use App\Models\Application;
use App\Models\Assignment;
use App\Models\Assistant;
use App\Models\Student;
use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_dashboard_statistics_and_recent_applications(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $studentUser = User::factory()->create([
            'name' => 'Ayse Student',
            'role' => User::ROLE_STUDENT,
        ]);

        $assistantUser = User::factory()->create([
            'name' => 'Mehmet Assistant',
            'role' => User::ROLE_ASSISTANT,
        ]);

        $student = Student::create([
            'user_id' => $studentUser->id,
        ]);

        $assistant = Assistant::create([
            'user_id' => $assistantUser->id,
        ]);

        Assignment::create([
            'student_id' => $student->id,
            'assistant_id' => $assistant->id,
            'assigned_at' => '2026-05-10',
        ]);

        $university = University::create([
            'name' => 'Istanbul University',
            'country' => 'Turkey',
        ]);

        Application::create([
            'student_id' => $student->id,
            'assistant_id' => $assistant->id,
            'university_id' => $university->id,
            'program_name' => 'Computer Science',
            'intake_term' => 'Fall 2026',
            'status' => 'submitted',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Admin Dashboard');
        $response->assertSee('1', false);
        $response->assertSee('Total Users');
        $response->assertSee('Quick Actions');
        $response->assertSee('Recent Users');
        $response->assertSee('Recent Assignments');
        $response->assertSee('Ayse Student');
        $response->assertSee('Mehmet Assistant');
        $response->assertSee('Istanbul University');
        $response->assertSee('Computer Science');
        $response->assertSee('submitted');
    }

    public function test_student_cannot_access_admin_dashboard(): void
    {
        $student = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $response = $this->actingAs($student)->get(route('admin.dashboard'));

        $response->assertForbidden();
    }
}
