<?php

namespace Tests\Feature\Admin;

use App\Models\Application;
use App\Models\Assistant;
use App\Models\Message;
use App\Models\Student;
use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationMonitoringTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_application_monitoring_index(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $studentUser = User::factory()->create([
            'name' => 'Monitoring Student',
            'role' => User::ROLE_STUDENT,
        ]);

        $assistantUser = User::factory()->create([
            'name' => 'Monitoring Assistant',
            'role' => User::ROLE_ASSISTANT,
        ]);

        $student = Student::create([
            'user_id' => $studentUser->id,
        ]);

        $assistant = Assistant::create([
            'user_id' => $assistantUser->id,
        ]);

        $university = University::create([
            'name' => 'Marmara University',
            'country' => 'Turkey',
        ]);

        Application::create([
            'student_id' => $student->id,
            'assistant_id' => $assistant->id,
            'university_id' => $university->id,
            'program_name' => 'International Trade',
            'intake_term' => 'Fall 2026',
            'status' => 'in_review',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.applications.index'));

        $response->assertOk();
        $response->assertSee('Application Monitoring');
        $response->assertSee('Monitoring Student');
        $response->assertSee('Monitoring Assistant');
        $response->assertSee('International Trade');
    }

    public function test_admin_can_filter_applications_by_status(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $studentUser = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $student = Student::create([
            'user_id' => $studentUser->id,
        ]);

        $university = University::create([
            'name' => 'Selcuk University',
            'country' => 'Turkey',
        ]);

        Application::create([
            'student_id' => $student->id,
            'assistant_id' => null,
            'university_id' => $university->id,
            'program_name' => 'History',
            'intake_term' => 'Fall 2026',
            'status' => 'draft',
        ]);

        Application::create([
            'student_id' => $student->id,
            'assistant_id' => null,
            'university_id' => $university->id,
            'program_name' => 'Sociology',
            'intake_term' => 'Fall 2026',
            'status' => 'accepted',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.applications.index', ['status' => 'accepted']));

        $response->assertOk();
        $response->assertSee('Sociology');
        $response->assertDontSee('History');
    }

    public function test_admin_can_view_application_monitoring_details(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $studentUser = User::factory()->create([
            'name' => 'Detail Student',
            'role' => User::ROLE_STUDENT,
        ]);

        $assistantUser = User::factory()->create([
            'name' => 'Detail Assistant',
            'role' => User::ROLE_ASSISTANT,
        ]);

        $student = Student::create([
            'user_id' => $studentUser->id,
        ]);

        $assistant = Assistant::create([
            'user_id' => $assistantUser->id,
        ]);

        $university = University::create([
            'name' => 'Akdeniz University',
            'country' => 'Turkey',
        ]);

        $application = Application::create([
            'student_id' => $student->id,
            'assistant_id' => $assistant->id,
            'university_id' => $university->id,
            'program_name' => 'Tourism Management',
            'intake_term' => 'Spring 2027',
            'status' => 'submitted',
            'notes' => 'Admin review sample',
        ]);

        Message::create([
            'sender_id' => $studentUser->id,
            'receiver_id' => $assistantUser->id,
            'application_id' => $application->id,
            'subject' => 'Question',
            'body' => 'Can you review my timeline?',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.applications.show', $application));

        $response->assertOk();
        $response->assertSee('Application Monitoring Details');
        $response->assertSee('Detail Student');
        $response->assertSee('Detail Assistant');
        $response->assertSee('Tourism Management');
        $response->assertSee('Admin review sample');
        $response->assertSee('Can you review my timeline?');
    }

    public function test_student_cannot_access_admin_application_monitoring_routes(): void
    {
        $student = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $response = $this->actingAs($student)->get(route('admin.applications.index'));

        $response->assertForbidden();
    }
}
