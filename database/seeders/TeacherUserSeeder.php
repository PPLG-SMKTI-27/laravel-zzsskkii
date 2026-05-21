<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class TeacherUserSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'teacher@kia.com'],
            [
                'name' => 'Teacher KIA',
                'password' => 'teacher123',
                'role' => 'teacher',
                'is_teacher' => true,
                'age' => 28,
            ]
        );
    }
}
