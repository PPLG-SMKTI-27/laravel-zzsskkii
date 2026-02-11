<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project; // Pastikan Model Project sudah ada
use App\Models\Skill;   // Pastikan Model Skill sudah ada

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        // Data Proyek (Table: projects)
        Project::create([
            'title' => 'Web Development',
            'description' => 'Membangun landing page responsif menggunakan Laravel dan Tailwind CSS.',
            'image' => 'project1.jpg',
            'status' => 'Active'
        ]);

        // Data Keahlian (Table: skills)
        Skill::create(['name' => 'UI/UX Design', 'percentage' => 90]);
        Skill::create(['name' => 'Web Development', 'percentage' => 95]);
        Skill::create(['name' => 'Branding', 'percentage' => 80]);
    }
}