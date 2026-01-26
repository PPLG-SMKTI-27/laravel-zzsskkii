<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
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
        // User::factory(10)->create();

        $user1 = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $user2 = User::factory()->create([
            'name' => 'Admin KIA',
            'email' => 'admin@kia.com',
            'password' => 'admin123',
        ]);

        // Create sample projects for admin user
        Project::create([
            'name' => 'KIA Management System',
            'description' => 'Platform manajemen proyek yang dirancang untuk membantu tim bekerja lebih efisien melalui visualisasi data yang rapi.',
            'category' => 'Featured Platform',
            'technologies' => ['Laravel', 'Vue.js', 'Tailwind CSS'],
            'status' => 'Active',
            'user_id' => $user2->id,
        ]);

        Project::create([
            'name' => 'Sistem Inventory',
            'description' => 'Aplikasi manajemen inventory real-time dengan tracking stok otomatis dan laporan menyeluruh.',
            'category' => 'Web Application',
            'technologies' => ['Laravel', 'MySQL', 'Bootstrap'],
            'status' => 'Active',
            'user_id' => $user2->id,
        ]);

        Project::create([
            'name' => 'Dashboard Analytics',
            'description' => 'Dashboard interaktif untuk menganalisis data bisnis dengan visualisasi yang menarik.',
            'category' => 'Data Analytics',
            'technologies' => ['Laravel', 'Chart.js', 'Tailwind CSS'],
            'status' => 'In Development',
            'user_id' => $user2->id,
        ]);

        Project::create([
            'name' => 'CRM Platform',
            'description' => 'Platform manajemen hubungan pelanggan dengan fitur automation dan reporting.',
            'category' => 'Business Solution',
            'technologies' => ['Laravel', 'PostgreSQL', 'React'],
            'status' => 'Active',
            'user_id' => $user2->id,
        ]);

        Project::create([
            'name' => 'Mobile App Backend',
            'description' => 'RESTful API untuk aplikasi mobile dengan authentication dan real-time updates.',
            'category' => 'API Development',
            'technologies' => ['Laravel', 'JWT', 'Redis'],
            'status' => 'Completed',
            'user_id' => $user2->id,
        ]);
    }
}
