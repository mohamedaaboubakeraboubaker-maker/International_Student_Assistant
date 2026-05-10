<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Mohamed Aboubaker',
            'email' => 'admin@example.com',
            'role' => User::ROLE_ADMIN,
            'password'=>'123456789'
        ]);

       

        User::factory()->create([
            'name' => 'Alhasan',
            'email' => 'assistant@example.com',
            'role' => User::ROLE_ASSISTANT,
            'password'=>'123456799'
        ]);
    }
}
