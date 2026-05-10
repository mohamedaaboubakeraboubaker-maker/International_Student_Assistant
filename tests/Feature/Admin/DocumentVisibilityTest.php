<?php

namespace Tests\Feature\Admin;

use App\Models\Application;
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

    public function test_admin_can_see_documents_on_application_monitoring_details(): void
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
            'name' => 'Atilim University',
            'country' => 'Turkey',
        ]);

        $application = Application::create([
            'student_id' => $student->id,
            'assistant_id' => null,
            'university_id' => $university->id,
            'program_name' => 'Marketing',
            'intake_term' => 'Fall 2026',
            'status' => 'submitted',
        ]);

        Document::create([
            'student_id' => $student->id,
            'application_id' => $application->id,
            'document_type' => 'transcript',
            'original_name' => 'transcript.pdf',
            'file_path' => 'documents/sample/transcript.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 120,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.applications.show', $application));

        $response->assertOk();
        $response->assertSee('Documents');
        $response->assertSee('transcript');
        $response->assertSee('transcript.pdf');
    }

    public function test_admin_can_download_application_document(): void
    {
        Storage::fake('local');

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
            'name' => 'Ufuk University',
            'country' => 'Turkey',
        ]);

        $application = Application::create([
            'student_id' => $student->id,
            'assistant_id' => null,
            'university_id' => $university->id,
            'program_name' => 'Management',
            'intake_term' => 'Spring 2027',
            'status' => 'submitted',
        ]);

        $path = 'documents/'.$student->id.'/applications/'.$application->id.'/recommendation.pdf';
        Storage::disk('local')->put($path, 'recommendation-content');

        $document = Document::create([
            'student_id' => $student->id,
            'application_id' => $application->id,
            'document_type' => 'recommendation_letter',
            'original_name' => 'recommendation.pdf',
            'file_path' => $path,
            'mime_type' => 'application/pdf',
            'file_size' => 60,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.applications.documents.download', [$application, $document]));

        $response->assertOk();
    }
}
