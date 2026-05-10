<?php

namespace Tests\Feature\Assistant;

use App\Models\Application;
use App\Models\Assistant;
use App\Models\Document;
use App\Models\Student;
use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentVisibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_assistant_can_see_documents_on_assigned_application_details(): void
    {
        $assistantUser = User::factory()->create([
            'role' => User::ROLE_ASSISTANT,
        ]);

        $studentUser = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $assistant = Assistant::create([
            'user_id' => $assistantUser->id,
        ]);

        $student = Student::create([
            'user_id' => $studentUser->id,
        ]);

        $university = University::create([
            'name' => 'Yeditepe University',
            'country' => 'Turkey',
        ]);

        $application = Application::create([
            'student_id' => $student->id,
            'assistant_id' => $assistant->id,
            'university_id' => $university->id,
            'program_name' => 'Psychology',
            'intake_term' => 'Fall 2026',
            'status' => 'in_review',
        ]);

        Document::create([
            'student_id' => $student->id,
            'application_id' => $application->id,
            'document_type' => 'passport',
            'original_name' => 'passport.pdf',
            'file_path' => 'documents/sample/passport.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 100,
        ]);

        $response = $this->actingAs($assistantUser)->get(route('assistant.applications.show', $application));

        $response->assertOk();
        $response->assertSee('Documents');
        $response->assertSee('passport');
        $response->assertSee('passport.pdf');
    }

    public function test_assistant_can_download_document_for_assigned_application(): void
    {
        Storage::fake('local');

        $assistantUser = User::factory()->create([
            'role' => User::ROLE_ASSISTANT,
        ]);

        $studentUser = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $assistant = Assistant::create([
            'user_id' => $assistantUser->id,
        ]);

        $student = Student::create([
            'user_id' => $studentUser->id,
        ]);

        $university = University::create([
            'name' => 'Baskent University',
            'country' => 'Turkey',
        ]);

        $application = Application::create([
            'student_id' => $student->id,
            'assistant_id' => $assistant->id,
            'university_id' => $university->id,
            'program_name' => 'Design',
            'intake_term' => 'Spring 2027',
            'status' => 'submitted',
        ]);

        $path = 'documents/'.$student->id.'/applications/'.$application->id.'/portfolio.pdf';
        Storage::disk('local')->put($path, 'portfolio-content');

        $document = Document::create([
            'student_id' => $student->id,
            'application_id' => $application->id,
            'document_type' => 'portfolio',
            'original_name' => 'portfolio.pdf',
            'file_path' => $path,
            'mime_type' => 'application/pdf',
            'file_size' => 50,
        ]);

        $response = $this->actingAs($assistantUser)->get(route('assistant.applications.documents.download', [$application, $document]));

        $response->assertOk();
    }
}
