<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $manager  = User::where('email', 'manager@pms.com')->first();
        $alice    = User::where('email', 'alice@pms.com')->first();
        $bob      = User::where('email', 'bob@pms.com')->first();
        $carol    = User::where('email', 'carol@pms.com')->first();

        // Project 1
        $project1 = Project::create([
            'name'        => 'Website Redesign',
            'description' => 'Complete redesign of the company website.',
            'start_date'  => '2024-01-01',
            'end_date'    => '2024-06-30',
            'status'      => 'active',
            'created_by'  => $manager->id,
        ]);

        // Assign team members
        $project1->members()->attach([
            $manager->id => ['role_in_project' => 'manager'],
            $alice->id   => ['role_in_project' => 'member'],
            $bob->id     => ['role_in_project' => 'member'],
        ]);

        // Create tasks for project 1
        Task::create([
            'project_id'      => $project1->id,
            'title'           => 'Design wireframes',
            'description'     => 'Create wireframes for all pages.',
            'priority'        => 'high',
            'status'          => 'completed',
            'due_date'        => '2024-02-15',
            'estimated_hours' => 20,
            'assigned_to'     => $alice->id,
            'created_by'      => $manager->id,
        ]);

        Task::create([
            'project_id'      => $project1->id,
            'title'           => 'Develop homepage',
            'description'     => 'Code the new homepage.',
            'priority'        => 'high',
            'status'          => 'in_progress',
            'due_date'        => '2024-03-30',
            'estimated_hours' => 40,
            'assigned_to'     => $bob->id,
            'created_by'      => $manager->id,
        ]);

        // Project 2
        $project2 = Project::create([
            'name'        => 'Mobile App Development',
            'description' => 'Build a new mobile application.',
            'start_date'  => '2024-02-01',
            'end_date'    => '2024-09-30',
            'status'      => 'planning',
            'created_by'  => $manager->id,
        ]);

        $project2->members()->attach([
            $manager->id => ['role_in_project' => 'manager'],
            $carol->id   => ['role_in_project' => 'member'],
        ]);

        Task::create([
            'project_id'      => $project2->id,
            'title'           => 'Define app requirements',
            'description'     => 'Document all app features and requirements.',
            'priority'        => 'medium',
            'status'          => 'to_do',
            'due_date'        => '2024-02-28',
            'estimated_hours' => 10,
            'assigned_to'     => $carol->id,
            'created_by'      => $manager->id,
        ]);
    }
}
