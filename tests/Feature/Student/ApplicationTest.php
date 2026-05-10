<?php

namespace Tests\Feature\Student;

use App\Models\Application;
use App\Models\Student;
use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_view_their_applications_index(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $student = Student::create([
            'user_id' => $user->id,
        ]);

        $university = University::create([
            'name' => 'Bogazici University',
            'country' => 'Turkey',
        ]);

        Application::create([
            'student_id' => $student->id,
            'university_id' => $university->id,
            'assistant_id' => null,
            'program_name' => 'Computer Engineering',
            'intake_term' => 'Fall 2026',
            'status' => 'draft',
        ]);

        $response = $this->actingAs($user)->get(route('student.applications.index'));

        $response->assertOk();
        $response->assertSee('My Applications');
        $response->assertSee('Bogazici University');
        $response->assertSee('Computer Engineering');
    }

    public function test_student_can_create_an_application(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $student = Student::create([
            'user_id' => $user->id,
        ]);

        $university = University::create([
            'name' => 'Middle East Technical University',
            'country' => 'Turkey',
        ]);

        $response = $this->actingAs($user)->post(route('student.applications.store'), [
            'university_id' => $university->id,
            'program_name' => 'Information Systems',
            'intake_term' => 'Spring 2027',
            'status' => 'submitted',
            'notes' => 'Priority application',
        ]);

        $application = Application::first();

        $response->assertRedirect(route('student.applications.show', $application));
        $response->assertSessionHas('status', 'application-created');

        $this->assertDatabaseHas('applications', [
            'student_id' => $student->id,
            'university_id' => $university->id,
            'program_name' => 'Information Systems',
            'intake_term' => 'Spring 2027',
            'status' => 'submitted',
            'notes' => 'Priority application',
        ]);
    }

    public function test_student_can_view_only_their_own_application(): void
    {
        $firstUser = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $secondUser = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $firstStudent = Student::create([
            'user_id' => $firstUser->id,
        ]);

        $secondStudent = Student::create([
            'user_id' => $secondUser->id,
        ]);

        $university = University::create([
            'name' => 'Yildiz Technical University',
            'country' => 'Turkey',
        ]);

        $application = Application::create([
            'student_id' => $secondStudent->id,
            'assistant_id' => null,
            'university_id' => $university->id,
            'program_name' => 'Architecture',
            'intake_term' => 'Fall 2026',
            'status' => 'draft',
        ]);

        $response = $this->actingAs($firstUser)->get(route('student.applications.show', $application));

        $response->assertNotFound();
    }

    public function test_student_can_update_their_own_application(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $student = Student::create([
            'user_id' => $user->id,
        ]);

        $firstUniversity = University::create([
            'name' => 'Ankara University',
            'country' => 'Turkey',
        ]);

        $secondUniversity = University::create([
            'name' => 'Istanbul University',
            'country' => 'Turkey',
        ]);

        $application = Application::create([
            'student_id' => $student->id,
            'assistant_id' => null,
            'university_id' => $firstUniversity->id,
            'program_name' => 'Economics',
            'intake_term' => 'Fall 2026',
            'status' => 'draft',
            'notes' => 'Initial note',
        ]);

        $response = $this->actingAs($user)->patch(route('student.applications.update', $application), [
            'university_id' => $secondUniversity->id,
            'program_name' => 'Business Administration',
            'intake_term' => 'Spring 2027',
            'status' => 'submitted',
            'notes' => 'Updated note',
        ]);

        $response->assertRedirect(route('student.applications.show', $application));
        $response->assertSessionHas('status', 'application-updated');

        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'student_id' => $student->id,
            'university_id' => $secondUniversity->id,
            'program_name' => 'Business Administration',
            'intake_term' => 'Spring 2027',
            'status' => 'submitted',
            'notes' => 'Updated note',
        ]);
    }

    public function test_student_cannot_edit_or_update_another_students_application(): void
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
            'name' => 'Marmara University',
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

        $editResponse = $this->actingAs($firstUser)->get(route('student.applications.edit', $application));
        $updateResponse = $this->actingAs($firstUser)->patch(route('student.applications.update', $application), [
            'university_id' => $university->id,
            'program_name' => 'Law',
            'intake_term' => 'Fall 2026',
            'status' => 'draft',
        ]);

        $editResponse->assertNotFound();
        $updateResponse->assertNotFound();
    }

    public function test_assistant_cannot_access_student_application_routes(): void
    {
        $assistant = User::factory()->create([
            'role' => User::ROLE_ASSISTANT,
        ]);

        $response = $this->actingAs($assistant)->get(route('student.applications.index'));

        $response->assertForbidden();
    }
}
