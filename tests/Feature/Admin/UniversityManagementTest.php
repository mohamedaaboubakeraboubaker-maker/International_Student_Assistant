<?php

namespace Tests\Feature\Admin;

use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UniversityManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_university_management_index(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        University::create([
            'name' => 'Bogazici University',
            'country' => 'Turkey',
            'city' => 'Istanbul',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.universities.index'));

        $response->assertOk();
        $response->assertSee('University Management');
        $response->assertSee('Bogazici University');
    }

    public function test_admin_can_create_university(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.universities.store'), [
            'name' => 'Middle East Technical University',
            'country' => 'Turkey',
            'city' => 'Ankara',
            'website' => 'https://www.metu.edu.tr',
        ]);

        $response->assertRedirect(route('admin.universities.index'));
        $response->assertSessionHas('status', 'university-created');

        $this->assertDatabaseHas('universities', [
            'name' => 'Middle East Technical University',
            'country' => 'Turkey',
            'city' => 'Ankara',
        ]);
    }

    public function test_admin_can_update_university(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $university = University::create([
            'name' => 'Old Name University',
            'country' => 'Turkey',
            'city' => 'Izmir',
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.universities.update', $university), [
            'name' => 'Updated Name University',
            'country' => 'Turkey',
            'city' => 'Izmir',
            'website' => 'https://www.updated.edu.tr',
        ]);

        $response->assertRedirect(route('admin.universities.index'));
        $response->assertSessionHas('status', 'university-updated');

        $this->assertDatabaseHas('universities', [
            'id' => $university->id,
            'name' => 'Updated Name University',
            'website' => 'https://www.updated.edu.tr',
        ]);
    }

    public function test_student_cannot_access_admin_university_management_routes(): void
    {
        $student = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $response = $this->actingAs($student)->get(route('admin.universities.index'));

        $response->assertForbidden();
    }
}
