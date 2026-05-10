<?php

namespace Tests\Feature\Database;

use App\Models\University;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class UniversityDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_universities_table_has_expected_columns(): void
    {
        $this->assertTrue(Schema::hasTable('universities'));

        $this->assertTrue(Schema::hasColumns('universities', [
            'id',
            'name',
            'country',
            'city',
            'website',
            'created_at',
            'updated_at',
        ]));
    }

    public function test_university_model_allows_mass_assignment_for_expected_fields(): void
    {
        $university = University::create([
            'name' => 'Istanbul Technical University',
            'country' => 'Turkey',
            'city' => 'Istanbul',
            'website' => 'https://www.itu.edu.tr',
        ]);

        $this->assertDatabaseHas('universities', [
            'id' => $university->id,
            'name' => 'Istanbul Technical University',
            'country' => 'Turkey',
            'city' => 'Istanbul',
            'website' => 'https://www.itu.edu.tr',
        ]);
    }
}
