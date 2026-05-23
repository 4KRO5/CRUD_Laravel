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
            'name' => 'Admin Principal',
            'email' => 'admin@example.com',
            'role' => User::ROLE_ADMIN,
            'password' => bcrypt('Admin12345!'),
        ]);

        User::factory(12)->create();
    }
}
