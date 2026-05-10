<?php

namespace Tests\Feature\Admin;

use App\Models\Assistant;
use App\Models\Assignment;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssignmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_assignment_index(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $studentUser = User::factory()->create([
            'name' => 'Assigned Student',
            'role' => User::ROLE_STUDENT,
        ]);

        $assistantUser = User::factory()->create([
            'name' => 'Assigned Assistant',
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

        $response = $this->actingAs($admin)->get(route('admin.assignments.index'));

        $response->assertOk();
        $response->assertSee('Assistant Assignments');
        $response->assertSee('Assigned Student');
        $response->assertSee('Assigned Assistant');
    }

    public function test_admin_can_create_assignment(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $studentUser = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $assistantUser = User::factory()->create([
            'role' => User::ROLE_ASSISTANT,
        ]);

        $student = Student::create([
            'user_id' => $studentUser->id,
        ]);

        $assistant = Assistant::create([
            'user_id' => $assistantUser->id,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.assignments.store'), [
            'student_id' => $student->id,
            'assistant_id' => $assistant->id,
            'assigned_at' => '2026-05-10',
        ]);

        $response->assertRedirect(route('admin.assignments.index'));
        $response->assertSessionHas('status', 'assignment-created');

        $this->assertDatabaseHas('assignments', [
            'student_id' => $student->id,
            'assistant_id' => $assistant->id,
            'assigned_at' => '2026-05-10',
        ]);
    }

    public function test_student_cannot_access_admin_assignment_routes(): void
    {
        $student = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $response = $this->actingAs($student)->get(route('admin.assignments.index'));

        $response->assertForbidden();
    }
}
