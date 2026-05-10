<?php

namespace Tests\Feature\Student;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_view_student_profile_page(): void
    {
        $student = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $response = $this->actingAs($student)->get(route('student.profile.edit'));

        $response->assertOk();
        $response->assertSee('Student Profile');
        $response->assertSee('Save Profile');
    }

    public function test_student_can_create_or_update_their_profile(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $response = $this->actingAs($user)->patch(route('student.profile.update'), [
            'phone' => '+90 555 111 2233',
            'date_of_birth' => '2004-09-15',
            'nationality' => 'Turkish',
            'passport_number' => 'TR123456',
            'current_country' => 'Turkey',
        ]);

        $response->assertRedirect(route('student.profile.edit'));
        $response->assertSessionHas('status', 'student-profile-updated');

        $this->assertDatabaseHas('students', [
            'user_id' => $user->id,
            'phone' => '+90 555 111 2233',
            'date_of_birth' => '2004-09-15',
            'nationality' => 'Turkish',
            'passport_number' => 'TR123456',
            'current_country' => 'Turkey',
        ]);
    }

    public function test_assistant_cannot_access_student_profile_routes(): void
    {
        $assistant = User::factory()->create([
            'role' => User::ROLE_ASSISTANT,
        ]);

        $response = $this->actingAs($assistant)->get(route('student.profile.edit'));

        $response->assertForbidden();
    }
}
