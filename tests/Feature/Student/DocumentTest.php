<?php

namespace Tests\Feature\Student;

use App\Models\Application;
use App\Models\Document;
use App\Models\Student;
use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_view_document_upload_page_for_owned_application(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $student = Student::create([
            'user_id' => $user->id,
        ]);

        $university = University::create([
            'name' => 'TED University',
            'country' => 'Turkey',
        ]);

        $application = Application::create([
            'student_id' => $student->id,
            'assistant_id' => null,
            'university_id' => $university->id,
            'program_name' => 'Business',
            'intake_term' => 'Fall 2026',
            'status' => 'draft',
        ]);

        $response = $this->actingAs($user)->get(route('student.applications.documents.create', $application));

        $response->assertOk();
        $response->assertSee('Upload Document');
        $response->assertSee('Document Type');
    }

    public function test_student_can_upload_document_for_owned_application(): void
    {
        Storage::fake('local');

        $user = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $student = Student::create([
            'user_id' => $user->id,
        ]);

        $university = University::create([
            'name' => 'Koc University',
            'country' => 'Turkey',
        ]);

        $application = Application::create([
            'student_id' => $student->id,
            'assistant_id' => null,
            'university_id' => $university->id,
            'program_name' => 'Finance',
            'intake_term' => 'Spring 2027',
            'status' => 'submitted',
        ]);

        $file = UploadedFile::fake()->create('passport.pdf', 200, 'application/pdf');

        $response = $this->actingAs($user)->post(route('student.applications.documents.store', $application), [
            'document_type' => 'passport',
            'file' => $file,
        ]);

        $response->assertRedirect(route('student.applications.show', $application));
        $response->assertSessionHas('status', 'document-uploaded');

        $document = Document::first();

        $this->assertDatabaseHas('documents', [
            'student_id' => $student->id,
            'application_id' => $application->id,
            'document_type' => 'passport',
            'original_name' => 'passport.pdf',
        ]);

        Storage::disk('local')->assertExists($document->file_path);
    }

    public function test_student_can_download_owned_document(): void
    {
        Storage::fake('local');

        $user = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $student = Student::create([
            'user_id' => $user->id,
        ]);

        $university = University::create([
            'name' => 'Sabanci University',
            'country' => 'Turkey',
        ]);

        $application = Application::create([
            'student_id' => $student->id,
            'assistant_id' => null,
            'university_id' => $university->id,
            'program_name' => 'Economics',
            'intake_term' => 'Fall 2026',
            'status' => 'submitted',
        ]);

        $path = 'documents/'.$student->id.'/applications/'.$application->id.'/transcript.pdf';
        Storage::disk('local')->put($path, 'file-content');

        $document = Document::create([
            'student_id' => $student->id,
            'application_id' => $application->id,
            'document_type' => 'transcript',
            'original_name' => 'transcript.pdf',
            'file_path' => $path,
            'mime_type' => 'application/pdf',
            'file_size' => 12,
        ]);

        $response = $this->actingAs($user)->get(route('student.applications.documents.download', [$application, $document]));

        $response->assertOk();
    }

    public function test_student_cannot_manage_documents_for_another_students_application(): void
    {
        $firstUser = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $secondUser = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        Student::create([
            'user_id' => $firstUser->id,
        ]);

        $secondStudent = Student::create([
            'user_id' => $secondUser->id,
        ]);

        $university = University::create([
            'name' => 'Bilkent University',
            'country' => 'Turkey',
        ]);

        $application = Application::create([
            'student_id' => $secondStudent->id,
            'assistant_id' => null,
            'university_id' => $university->id,
            'program_name' => 'Law',
            'intake_term' => 'Fall 2026',
            'status' => 'draft',
        ]);

        $createResponse = $this->actingAs($firstUser)->get(route('student.applications.documents.create', $application));

        $createResponse->assertNotFound();
    }
}
