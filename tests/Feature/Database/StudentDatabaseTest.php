<?php

namespace Tests\Feature\Database;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class StudentDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_table_has_expected_columns(): void
    {
        $this->assertTrue(Schema::hasTable('students'));

        $this->assertTrue(Schema::hasColumns('students', [
            'id',
            'user_id',
            'phone',
            'date_of_birth',
            'nationality',
            'passport_number',
            'current_country',
            'created_at',
            'updated_at',
        ]));
    }

    public function test_user_and_student_have_the_expected_one_to_one_relationship(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $student = Student::create([
            'user_id' => $user->id,
            'phone' => '+90 555 000 0000',
            'nationality' => 'Turkish',
        ]);

        $this->assertTrue($student->user->is($user));
        $this->assertTrue($user->student->is($student));
    }

    public function test_a_user_can_have_only_one_student_record(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        Student::create([
            'user_id' => $user->id,
        ]);

        $this->expectException(QueryException::class);

        Student::create([
            'user_id' => $user->id,
        ]);
    }
}
