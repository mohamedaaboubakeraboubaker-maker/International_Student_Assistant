<?php

namespace Tests\Feature\Database;

use App\Models\Application;
use App\Models\Assistant;
use App\Models\Student;
use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ApplicationDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_applications_table_has_expected_columns(): void
    {
        $this->assertTrue(Schema::hasTable('applications'));

        $this->assertTrue(Schema::hasColumns('applications', [
            'id',
            'student_id',
            'assistant_id',
            'university_id',
            'program_name',
            'intake_term',
            'status',
            'submitted_at',
            'notes',
            'created_at',
            'updated_at',
        ]));
    }

    public function test_application_belongs_to_student_assistant_and_university(): void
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
            'name' => 'Bogazici University',
            'country' => 'Turkey',
        ]);

        $application = Application::create([
            'student_id' => $student->id,
            'assistant_id' => $assistant->id,
            'university_id' => $university->id,
            'program_name' => 'Computer Engineering',
            'intake_term' => 'Fall 2026',
            'status' => 'in_review',
        ]);

        $this->assertTrue($application->student->is($student));
        $this->assertTrue($application->assistant->is($assistant));
        $this->assertTrue($application->university->is($university));
        $this->assertTrue($student->applications->contains($application));
        $this->assertTrue($assistant->applications->contains($application));
        $this->assertTrue($university->applications->contains($application));
    }

    public function test_application_can_be_created_without_an_assistant(): void
    {
        $studentUser = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $student = Student::create([
            'user_id' => $studentUser->id,
        ]);

        $university = University::create([
            'name' => 'Middle East Technical University',
            'country' => 'Turkey',
        ]);

        $application = Application::create([
            'student_id' => $student->id,
            'assistant_id' => null,
            'university_id' => $university->id,
            'program_name' => 'Business Administration',
            'intake_term' => 'Spring 2027',
        ]);

        $this->assertNull($application->assistant);
        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'assistant_id' => null,
        ]);
    }
}
