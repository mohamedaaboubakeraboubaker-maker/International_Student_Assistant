<?php

namespace Tests\Feature\Database;

use App\Models\Assistant;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AssistantDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_assistants_table_has_expected_columns(): void
    {
        $this->assertTrue(Schema::hasTable('assistants'));

        $this->assertTrue(Schema::hasColumns('assistants', [
            'id',
            'user_id',
            'phone',
            'specialization',
            'years_of_experience',
            'bio',
            'created_at',
            'updated_at',
        ]));
    }

    public function test_user_and_assistant_have_the_expected_one_to_one_relationship(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_ASSISTANT,
        ]);

        $assistant = Assistant::create([
            'user_id' => $user->id,
            'phone' => '+90 555 111 1111',
            'specialization' => 'Admissions Guidance',
        ]);

        $this->assertTrue($assistant->user->is($user));
        $this->assertTrue($user->assistant->is($assistant));
    }

    public function test_a_user_can_have_only_one_assistant_record(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_ASSISTANT,
        ]);

        Assistant::create([
            'user_id' => $user->id,
        ]);

        $this->expectException(QueryException::class);

        Assistant::create([
            'user_id' => $user->id,
        ]);
    }
}
