<?php

namespace Tests\Feature\Assistant;

use App\Models\Application;
use App\Models\Assistant;
use App\Models\Student;
use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_assistant_can_view_assigned_applications_index(): void
    {
        $assistantUser = User::factory()->create([
            'role' => User::ROLE_ASSISTANT,
        ]);

        $studentUser = User::factory()->create([
            'name' => 'Student Owner',
            'role' => User::ROLE_STUDENT,
        ]);

        $assistant = Assistant::create([
            'user_id' => $assistantUser->id,
        ]);

        $student = Student::create([
            'user_id' => $studentUser->id,
        ]);

        $university = University::create([
            'name' => 'Gazi University',
            'country' => 'Turkey',
        ]);

        Application::create([
            'student_id' => $student->id,
            'assistant_id' => $assistant->id,
            'university_id' => $university->id,
            'program_name' => 'Political Science',
            'intake_term' => 'Fall 2026',
            'status' => 'submitted',
        ]);

        $response = $this->actingAs($assistantUser)->get(route('assistant.applications.index'));

        $response->assertOk();
        $response->assertSee('Managed Applications');
        $response->assertSee('Student Owner');
        $response->assertSee('Political Science');
    }

    public function test_assistant_can_update_an_assigned_application(): void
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
            'name' => 'Dokuz Eylul University',
            'country' => 'Turkey',
        ]);

        $application = Application::create([
            'student_id' => $student->id,
            'assistant_id' => $assistant->id,
            'university_id' => $university->id,
            'program_name' => 'Public Administration',
            'intake_term' => 'Spring 2027',
            'status' => 'submitted',
            'notes' => 'Initial note',
        ]);

        $response = $this->actingAs($assistantUser)->patch(route('assistant.applications.update', $application), [
            'status' => 'in_review',
            'notes' => 'Assistant reviewed the application package.',
        ]);

        $response->assertRedirect(route('assistant.applications.show', $application));
        $response->assertSessionHas('status', 'assistant-application-updated');

        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'status' => 'in_review',
            'notes' => 'Assistant reviewed the application package.',
        ]);
    }

    public function test_assistant_cannot_manage_unassigned_application(): void
    {
        $firstAssistantUser = User::factory()->create([
            'role' => User::ROLE_ASSISTANT,
        ]);

        $secondAssistantUser = User::factory()->create([
            'role' => User::ROLE_ASSISTANT,
        ]);

        $studentUser = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $firstAssistant = Assistant::create([
            'user_id' => $firstAssistantUser->id,
        ]);

        $secondAssistant = Assistant::create([
            'user_id' => $secondAssistantUser->id,
        ]);

        $student = Student::create([
            'user_id' => $studentUser->id,
        ]);

        $university = University::create([
            'name' => 'Ege University',
            'country' => 'Turkey',
        ]);

        $application = Application::create([
            'student_id' => $student->id,
            'assistant_id' => $secondAssistant->id,
            'university_id' => $university->id,
            'program_name' => 'Journalism',
            'intake_term' => 'Fall 2026',
            'status' => 'submitted',
        ]);

        $showResponse = $this->actingAs($firstAssistantUser)->get(route('assistant.applications.show', $application));
        $updateResponse = $this->actingAs($firstAssistantUser)->patch(route('assistant.applications.update', $application), [
            'status' => 'in_review',
            'notes' => 'Unauthorized attempt',
        ]);

        $showResponse->assertNotFound();
        $updateResponse->assertNotFound();
    }

    public function test_student_cannot_access_assistant_application_routes(): void
    {
        $student = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $response = $this->actingAs($student)->get(route('assistant.applications.index'));

        $response->assertForbidden();
    }
}
