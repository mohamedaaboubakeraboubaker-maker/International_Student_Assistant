<?php

namespace Tests\Feature\Database;

use App\Models\Application;
use App\Models\Assistant;
use App\Models\Document;
use App\Models\Student;
use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DocumentDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_documents_table_has_expected_columns(): void
    {
        $this->assertTrue(Schema::hasTable('documents'));

        $this->assertTrue(Schema::hasColumns('documents', [
            'id',
            'student_id',
            'application_id',
            'document_type',
            'original_name',
            'file_path',
            'mime_type',
            'file_size',
            'created_at',
            'updated_at',
        ]));
    }

    public function test_document_belongs_to_student_and_application(): void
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
            'name' => 'Ankara University',
            'country' => 'Turkey',
        ]);

        $application = Application::create([
            'student_id' => $student->id,
            'assistant_id' => $assistant->id,
            'university_id' => $university->id,
            'program_name' => 'International Relations',
            'intake_term' => 'Fall 2026',
        ]);

        $document = Document::create([
            'student_id' => $student->id,
            'application_id' => $application->id,
            'document_type' => 'passport',
            'original_name' => 'passport.pdf',
            'file_path' => 'documents/passport.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 102400,
        ]);

        $this->assertTrue($document->student->is($student));
        $this->assertTrue($document->application->is($application));
        $this->assertTrue($student->documents->contains($document));
        $this->assertTrue($application->documents->contains($document));
    }

    public function test_document_can_be_created_without_an_application(): void
    {
        $studentUser = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $student = Student::create([
            'user_id' => $studentUser->id,
        ]);

        $document = Document::create([
            'student_id' => $student->id,
            'application_id' => null,
            'document_type' => 'transcript',
            'original_name' => 'transcript.pdf',
            'file_path' => 'documents/transcript.pdf',
        ]);

        $this->assertNull($document->application);
        $this->assertDatabaseHas('documents', [
            'id' => $document->id,
            'application_id' => null,
        ]);
    }
}
