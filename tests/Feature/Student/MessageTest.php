<?php

namespace Tests\Feature\Student;

use App\Models\Application;
use App\Models\Assignment;
use App\Models\Assistant;
use App\Models\Message;
use App\Models\Student;
use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_view_message_index(): void
    {
        [$studentUser, $assistantUser, $application] = $this->createStudentMessagingSetup();

        Message::create([
            'sender_id' => $assistantUser->id,
            'receiver_id' => $studentUser->id,
            'application_id' => $application->id,
            'subject' => 'Application Update',
            'body' => 'Please review your uploaded documents.',
        ]);

        $response = $this->actingAs($studentUser)->get(route('student.messages.index'));

        $response->assertOk();
        $response->assertSee('Messages');
        $response->assertSee('Application Update');
        $response->assertSee('Please review your uploaded documents.');
    }

    public function test_student_can_send_message_to_assigned_assistant(): void
    {
        [$studentUser, $assistantUser, $application] = $this->createStudentMessagingSetup();

        $response = $this->actingAs($studentUser)->post(route('student.messages.store'), [
            'receiver_id' => $assistantUser->id,
            'application_id' => $application->id,
            'subject' => 'Question About Deadline',
            'body' => 'Can you confirm the final submission deadline?',
        ]);

        $message = Message::first();

        $response->assertRedirect(route('student.messages.show', $message));
        $response->assertSessionHas('status', 'message-sent');

        $this->assertDatabaseHas('messages', [
            'sender_id' => $studentUser->id,
            'receiver_id' => $assistantUser->id,
            'application_id' => $application->id,
            'subject' => 'Question About Deadline',
        ]);
    }

    public function test_student_can_view_owned_message_and_it_marks_received_message_as_read(): void
    {
        [$studentUser, $assistantUser, $application] = $this->createStudentMessagingSetup();

        $message = Message::create([
            'sender_id' => $assistantUser->id,
            'receiver_id' => $studentUser->id,
            'application_id' => $application->id,
            'subject' => 'Missing Document',
            'body' => 'Please upload your transcript.',
        ]);

        $response = $this->actingAs($studentUser)->get(route('student.messages.show', $message));

        $response->assertOk();
        $response->assertSee('Missing Document');

        $this->assertNotNull($message->fresh()->read_at);
    }

    public function test_student_cannot_view_another_users_message(): void
    {
        [$studentUser] = $this->createStudentMessagingSetup();

        $otherStudent = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $otherAssistant = User::factory()->create([
            'role' => User::ROLE_ASSISTANT,
        ]);

        $message = Message::create([
            'sender_id' => $otherAssistant->id,
            'receiver_id' => $otherStudent->id,
            'subject' => 'Private Message',
            'body' => 'This should stay private.',
        ]);

        $response = $this->actingAs($studentUser)->get(route('student.messages.show', $message));

        $response->assertNotFound();
    }

    public function test_assistant_cannot_access_student_message_routes(): void
    {
        $assistant = User::factory()->create([
            'role' => User::ROLE_ASSISTANT,
        ]);

        $response = $this->actingAs($assistant)->get(route('student.messages.index'));

        $response->assertForbidden();
    }

    /**
     * @return array{0: User, 1: User, 2: Application}
     */
    private function createStudentMessagingSetup(): array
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

        $application = Application::create([
            'student_id' => $student->id,
            'assistant_id' => $assistant->id,
            'university_id' => $university->id,
            'program_name' => 'Computer Science',
            'intake_term' => 'Fall 2026',
            'status' => 'submitted',
        ]);

        return [$studentUser, $assistantUser, $application];
    }
}
