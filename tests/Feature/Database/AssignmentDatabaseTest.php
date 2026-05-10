<?php

namespace Tests\Feature\Database;

use App\Models\Assignment;
use App\Models\Assistant;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AssignmentDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_assignments_table_has_expected_columns(): void
    {
        $this->assertTrue(Schema::hasTable('assignments'));

        $this->assertTrue(Schema::hasColumns('assignments', [
            'id',
            'student_id',
            'assistant_id',
            'assigned_at',
            'created_at',
            'updated_at',
        ]));
    }

    public function test_assignment_belongs_to_student_and_assistant(): void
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

        $assignment = Assignment::create([
            'student_id' => $student->id,
            'assistant_id' => $assistant->id,
            'assigned_at' => '2026-05-09',
        ]);

        $this->assertTrue($assignment->student->is($student));
        $this->assertTrue($assignment->assistant->is($assistant));
        $this->assertTrue($student->assignments->contains($assignment));
        $this->assertTrue($assistant->assignments->contains($assignment));
    }
}
