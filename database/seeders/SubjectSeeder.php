<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            ['code' => 'DSA',   'slug' => 'dsa',        'name' => 'Data Structures & Algorithms', 'color' => 'teal',    'icon' => '🌳', 'description' => 'Arrays, trees, graphs, DP and problem-solving techniques'],
            ['code' => 'WEB',   'slug' => 'web',        'name' => 'Web Development',               'color' => 'navy',    'icon' => '🌐', 'description' => 'Frontend, backend, APIs, React, Laravel and more'],
            ['code' => 'DBMS',  'slug' => 'dbms',       'name' => 'Database Management Systems',   'color' => 'rust',    'icon' => '🗄', 'description' => 'SQL, normalization, transactions and NoSQL'],
            ['code' => 'OS',    'slug' => 'os',         'name' => 'Operating Systems',             'color' => 'violet',  'icon' => '⚙', 'description' => 'Processes, memory management, scheduling, deadlocks'],
            ['code' => 'NET',   'slug' => 'networks',   'name' => 'Computer Networks',             'color' => 'amber',   'icon' => '📡', 'description' => 'TCP/IP, OSI model, routing and protocols'],
            ['code' => 'ML',    'slug' => 'ml-ai',      'name' => 'Machine Learning & AI',         'color' => 'emerald', 'icon' => '🤖', 'description' => 'Supervised learning, neural networks, NLP'],
            ['code' => 'SDE',   'slug' => 'sde-prep',   'name' => 'SDE Interview Prep',            'color' => 'pink',    'icon' => '💼', 'description' => 'System design, behavioral, company-specific prep'],
            ['code' => 'PLAC',  'slug' => 'placements', 'name' => 'Placements & Internships',      'color' => 'indigo',  'icon' => '🎯', 'description' => 'Resume tips, aptitude, company experiences'],
        ];

        foreach ($subjects as $data) {
            Subject::updateOrCreate(['code' => $data['code']], $data);
        }

        $this->command->info('Subjects seeded: ' . count($subjects));
    }
}
