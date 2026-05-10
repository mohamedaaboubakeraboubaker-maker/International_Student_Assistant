<?php

namespace Tests\Feature\Database;

use App\Models\Application;
use App\Models\Assistant;
use App\Models\Message;
use App\Models\Student;
use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MessageDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_messages_table_has_expected_columns(): void
    {
        $this->assertTrue(Schema::hasTable('messages'));

        $this->assertTrue(Schema::hasColumns('messages', [
            'id',
            'sender_id',
            'receiver_id',
            'application_id',
            'subject',
            'body',
            'read_at',
            'created_at',
            'updated_at',
        ]));
    }

    public function test_message_belongs_to_sender_receiver_and_application(): void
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

        $university = University::create([
            'name' => 'Hacettepe University',
            'country' => 'Turkey',
        ]);

        $application = Application::create([
            'student_id' => $student->id,
            'assistant_id' => $assistant->id,
            'university_id' => $university->id,
            'program_name' => 'Economics',
            'intake_term' => 'Fall 2026',
        ]);

        $message = Message::create([
            'sender_id' => $studentUser->id,
            'receiver_id' => $assistantUser->id,
            'application_id' => $application->id,
            'subject' => 'Missing document',
            'body' => 'I have uploaded my transcript.',
        ]);

        $this->assertTrue($message->sender->is($studentUser));
        $this->assertTrue($message->receiver->is($assistantUser));
        $this->assertTrue($message->application->is($application));
        $this->assertTrue($studentUser->sentMessages->contains($message));
        $this->assertTrue($assistantUser->receivedMessages->contains($message));
        $this->assertTrue($application->messages->contains($message));
    }

    public function test_message_can_be_created_without_an_application(): void
    {
        $sender = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $receiver = User::factory()->create([
            'role' => User::ROLE_ASSISTANT,
        ]);

        $message = Message::create([
            'sender_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'application_id' => null,
            'body' => 'Hello, I need help choosing universities.',
        ]);

        $this->assertNull($message->application);
        $this->assertDatabaseHas('messages', [
            'id' => $message->id,
            'application_id' => null,
        ]);
    }
}
