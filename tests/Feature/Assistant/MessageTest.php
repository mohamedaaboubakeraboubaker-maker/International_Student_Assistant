<?php

namespace Tests\Feature\Assistant;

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

    public function test_assistant_can_view_message_index(): void
    {
        [$assistantUser, $studentUser, $application] = $this->createAssistantMessagingSetup();

        Message::create([
            'sender_id' => $studentUser->id,
            'receiver_id' => $assistantUser->id,
            'application_id' => $application->id,
            'subject' => 'Need Guidance',
            'body' => 'I need help with my application checklist.',
        ]);

        $response = $this->actingAs($assistantUser)->get(route('assistant.messages.index'));

        $response->assertOk();
        $response->assertSee('Messages');
        $response->assertSee('Need Guidance');
    }

    public function test_assistant_can_send_message_to_assigned_student(): void
    {
        [$assistantUser, $studentUser, $application] = $this->createAssistantMessagingSetup();

        $response = $this->actingAs($assistantUser)->post(route('assistant.messages.store'), [
            'receiver_id' => $studentUser->id,
            'application_id' => $application->id,
            'subject' => 'Please Upload Certificate',
            'body' => 'Please upload your language certificate by tomorrow.',
        ]);

        $message = Message::first();

        $response->assertRedirect(route('assistant.messages.show', $message));
        $response->assertSessionHas('status', 'message-sent');

        $this->assertDatabaseHas('messages', [
            'sender_id' => $assistantUser->id,
            'receiver_id' => $studentUser->id,
            'application_id' => $application->id,
            'subject' => 'Please Upload Certificate',
        ]);
    }

    public function test_assistant_can_view_owned_message_and_it_marks_received_message_as_read(): void
    {
        [$assistantUser, $studentUser, $application] = $this->createAssistantMessagingSetup();

        $message = Message::create([
            'sender_id' => $studentUser->id,
            'receiver_id' => $assistantUser->id,
            'application_id' => $application->id,
            'subject' => 'Question',
            'body' => 'Should I revise my SOP?',
        ]);

        $response = $this->actingAs($assistantUser)->get(route('assistant.messages.show', $message));

        $response->assertOk();
        $response->assertSee('Question');

        $this->assertNotNull($message->fresh()->read_at);
    }

    public function test_student_cannot_access_assistant_message_routes(): void
    {
        $student = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $response = $this->actingAs($student)->get(route('assistant.messages.index'));

        $response->assertForbidden();
    }

    /**
     * @return array{0: User, 1: User, 2: Application}
     */
    private function createAssistantMessagingSetup(): array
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
        ]);

        $student = Student::create([
            'user_id' => $studentUser->id,
        ]);

        Assignment::create([
            'student_id' => $student->id,
            'assistant_id' => $assistant->id,
            'assigned_at' => '2026-05-10',
        ]);

        $university = University::create([
            'name' => 'Bilkent University',
            'country' => 'Turkey',
        ]);

        $application = Application::create([
            'student_id' => $student->id,
            'assistant_id' => $assistant->id,
            'university_id' => $university->id,
            'program_name' => 'Economics',
            'intake_term' => 'Fall 2026',
            'status' => 'submitted',
        ]);

        return [$assistantUser, $studentUser, $application];
    }
}
