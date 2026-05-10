<?php

namespace Tests\Feature\Student;

use App\Models\Application;
use App\Models\Assistant;
use App\Models\Assignment;
use App\Models\Notification;
use App\Models\Student;
use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_view_notifications_index(): void
    {
        $studentUser = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        Student::create([
            'user_id' => $studentUser->id,
        ]);

        Notification::create([
            'user_id' => $studentUser->id,
            'title' => 'Assignment Created',
            'body' => 'An assistant has been assigned to you.',
            'type' => 'assignment',
        ]);

        $response = $this->actingAs($studentUser)->get(route('student.notifications.index'));

        $response->assertOk();
        $response->assertSee('Notifications');
        $response->assertSee('Assignment Created');
    }

    public function test_student_can_open_notification_and_mark_it_as_read(): void
    {
        $studentUser = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        Student::create([
            'user_id' => $studentUser->id,
        ]);

        $notification = Notification::create([
            'user_id' => $studentUser->id,
            'title' => 'Message Received',
            'body' => 'You have a new message.',
            'type' => 'message',
        ]);

        $response = $this->actingAs($studentUser)->get(route('student.notifications.show', $notification));

        $response->assertOk();
        $response->assertSee('Message Received');
        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_student_receives_notification_when_assistant_updates_application(): void
    {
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

        Assignment::create([
            'student_id' => $student->id,
            'assistant_id' => $assistant->id,
            'assigned_at' => '2026-05-10',
        ]);

        $university = University::create([
            'name' => 'YTU',
            'country' => 'Turkey',
        ]);

        $application = Application::create([
            'student_id' => $student->id,
            'assistant_id' => $assistant->id,
            'university_id' => $university->id,
            'program_name' => 'Architecture',
            'intake_term' => 'Fall 2026',
            'status' => 'draft',
        ]);

        $response = $this->actingAs($assistantUser)->patch(route('assistant.applications.update', $application), [
            'status' => 'in_review',
            'notes' => 'Initial review started.',
        ]);

        $response->assertRedirect(route('assistant.applications.show', $application));

        $this->assertDatabaseHas('notifications', [
            'user_id' => $studentUser->id,
            'type' => 'application_status',
        ]);
    }
}
