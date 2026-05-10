<?php

namespace Tests\Feature\Assistant;

use App\Models\Application;
use App\Models\Assignment;
use App\Models\Assistant;
use App\Models\Message;
use App\Models\Notification;
use App\Models\Student;
use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_assistant_can_view_dashboard_with_assignments_and_recent_activity(): void
    {
        $assistantUser = User::factory()->create([
            'name' => 'Assistant User',
            'role' => User::ROLE_ASSISTANT,
        ]);

        $studentUser = User::factory()->create([
            'name' => 'Student User',
            'role' => User::ROLE_STUDENT,
        ]);

        $assistant = Assistant::create([
            'user_id' => $assistantUser->id,
            'specialization' => 'Admissions Guidance',
        ]);

        $student = Student::create([
            'user_id' => $studentUser->id,
        ]);

        Assignment::create([
            'student_id' => $student->id,
            'assistant_id' => $assistant->id,
            'assigned_at' => '2026-05-09',
        ]);

        $university = University::create([
            'name' => 'Istanbul Technical University',
            'country' => 'Turkey',
        ]);

        $application = Application::create([
            'student_id' => $student->id,
            'assistant_id' => $assistant->id,
            'university_id' => $university->id,
            'program_name' => 'Industrial Engineering',
            'intake_term' => 'Fall 2026',
            'status' => 'submitted',
        ]);

        Message::create([
            'sender_id' => $studentUser->id,
            'receiver_id' => $assistantUser->id,
            'application_id' => $application->id,
            'subject' => 'Document Question',
            'body' => 'Should I upload my passport translation too?',
        ]);

        Notification::create([
            'user_id' => $assistantUser->id,
            'title' => 'New Student Assignment',
            'body' => 'A new student has been assigned to you.',
            'type' => 'assignment',
        ]);

        $response = $this->actingAs($assistantUser)->get(route('assistant.dashboard'));

        $response->assertOk();
        $response->assertSee('Assistant Dashboard');
        $response->assertSee('Admissions Guidance');
        $response->assertSee('Student User');
        $response->assertSee('Industrial Engineering');
        $response->assertSee('Istanbul Technical University');
        $response->assertSee('Should I upload my passport translation too?');
        $response->assertSee('New Student Assignment');
    }

    public function test_student_cannot_access_assistant_dashboard(): void
    {
        $student = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $response = $this->actingAs($student)->get(route('assistant.dashboard'));

        $response->assertForbidden();
    }
}
