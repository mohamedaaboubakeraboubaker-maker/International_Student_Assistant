<?php

namespace Tests\Feature\Assistant;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_assistant_can_view_assistant_profile_page(): void
    {
        $assistant = User::factory()->create([
            'role' => User::ROLE_ASSISTANT,
        ]);

        $response = $this->actingAs($assistant)->get(route('assistant.profile.edit'));

        $response->assertOk();
        $response->assertSee('Assistant Profile');
        $response->assertSee('Save Profile');
    }

    public function test_assistant_can_create_or_update_their_profile(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_ASSISTANT,
        ]);

        $response = $this->actingAs($user)->patch(route('assistant.profile.update'), [
            'phone' => '+90 555 444 7788',
            'specialization' => 'Visa and Admission Guidance',
            'years_of_experience' => 4,
            'bio' => 'I support students with document preparation and admissions planning.',
        ]);

        $response->assertRedirect(route('assistant.profile.edit'));
        $response->assertSessionHas('status', 'assistant-profile-updated');

        $this->assertDatabaseHas('assistants', [
            'user_id' => $user->id,
            'phone' => '+90 555 444 7788',
            'specialization' => 'Visa and Admission Guidance',
            'years_of_experience' => 4,
            'bio' => 'I support students with document preparation and admissions planning.',
        ]);
    }

    public function test_student_cannot_access_assistant_profile_routes(): void
    {
        $student = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $response = $this->actingAs($student)->get(route('assistant.profile.edit'));

        $response->assertForbidden();
    }
}
