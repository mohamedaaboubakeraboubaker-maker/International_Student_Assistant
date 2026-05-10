<?php

namespace Tests\Feature\Student;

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

    public function test_student_can_view_dashboard_with_profile_progress_and_recent_activity(): void
    {
        $studentUser = User::factory()->create([
            'name' => 'Student User',
            'role' => User::ROLE_STUDENT,
        ]);

        $assistantUser = User::factory()->create([
            'name' => 'Assistant User',
            'role' => User::ROLE_ASSISTANT,
        ]);

        $student = Student::create([
            'user_id' => $studentUser->id,
            'phone' => '+90 555 123 4567',
            'nationality' => 'Turkish',
            'current_country' => 'Turkey',
        ]);

        $assistant = Assistant::create([
            'user_id' => $assistantUser->id,
            'specialization' => 'Admissions',
        ]);

        Assignment::create([
            'student_id' => $student->id,
            'assistant_id' => $assistant->id,
            'assigned_at' => '2026-05-09',
        ]);

        $university = University::create([
            'name' => 'Ankara University',
            'country' => 'Turkey',
        ]);

        $application = Application::create([
            'student_id' => $student->id,
            'assistant_id' => $assistant->id,
            'university_id' => $university->id,
            'program_name' => 'Software Engineering',
            'intake_term' => 'Fall 2026',
            'status' => 'in_review',
        ]);

        Message::create([
            'sender_id' => $assistantUser->id,
            'receiver_id' => $studentUser->id,
            'application_id' => $application->id,
            'subject' => 'Application Review',
            'body' => 'Please upload your language certificate.',
        ]);

        Notification::create([
            'user_id' => $studentUser->id,
            'title' => 'Application Status Updated',
            'body' => 'Your application is now in review.',
            'type' => 'application_status',
        ]);

        $response = $this->actingAs($studentUser)->get(route('student.dashboard'));

        $response->assertOk();
        $response->assertSee('Student Dashboard');
        $response->assertSee('60%');
        $response->assertSee('Assistant User');
        $response->assertSee('Software Engineering');
        $response->assertSee('Ankara University');
        $response->assertSee('Please upload your language certificate.');
        $response->assertSee('Application Status Updated');
    }

    public function test_assistant_cannot_access_student_dashboard(): void
    {
        $assistant = User::factory()->create([
            'role' => User::ROLE_ASSISTANT,
        ]);

        $response = $this->actingAs($assistant)->get(route('student.dashboard'));

        $response->assertForbidden();
    }
}
