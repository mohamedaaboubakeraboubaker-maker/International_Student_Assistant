<?php

namespace Tests\Feature\Assistant;

use App\Models\Application;
use App\Models\Assistant;
use App\Models\Assignment;
use App\Models\Document;
use App\Models\Notification;
use App\Models\Student;
use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_assistant_can_view_notifications_index(): void
    {
        $assistantUser = User::factory()->create([
            'role' => User::ROLE_ASSISTANT,
        ]);

        Assistant::create([
            'user_id' => $assistantUser->id,
        ]);

        Notification::create([
            'user_id' => $assistantUser->id,
            'title' => 'New Document Uploaded',
            'body' => 'A student uploaded a new document.',
            'type' => 'document',
        ]);

        $response = $this->actingAs($assistantUser)->get(route('assistant.notifications.index'));

        $response->assertOk();
        $response->assertSee('Notifications');
        $response->assertSee('New Document Uploaded');
    }

    public function test_assistant_can_open_notification_and_mark_it_as_read(): void
    {
        $assistantUser = User::factory()->create([
            'role' => User::ROLE_ASSISTANT,
        ]);

        Assistant::create([
            'user_id' => $assistantUser->id,
        ]);

        $notification = Notification::create([
            'user_id' => $assistantUser->id,
            'title' => 'New Message',
            'body' => 'A student sent you a message.',
            'type' => 'message',
        ]);

        $response = $this->actingAs($assistantUser)->get(route('assistant.notifications.show', $notification));

        $response->assertOk();
        $response->assertSee('New Message');
        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_assistant_receives_notification_when_student_uploads_document(): void
    {
        Storage::fake('local');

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
            'name' => 'METU',
            'country' => 'Turkey',
        ]);

        $application = Application::create([
            'student_id' => $student->id,
            'assistant_id' => $assistant->id,
            'university_id' => $university->id,
            'program_name' => 'Engineering',
            'intake_term' => 'Fall 2026',
            'status' => 'submitted',
        ]);

        $file = UploadedFile::fake()->create('transcript.pdf', 200, 'application/pdf');

        $response = $this->actingAs($studentUser)->post(route('student.applications.documents.store', $application), [
            'document_type' => 'transcript',
            'file' => $file,
        ]);

        $response->assertRedirect(route('student.applications.show', $application));

        $this->assertDatabaseHas('notifications', [
            'user_id' => $assistantUser->id,
            'type' => 'document_uploaded',
        ]);
    }
}
