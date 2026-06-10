<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    private function makeManager(): User
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $user->assignRole('manager');
        return $user;
    }

    private function makeEmployee(): User
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $user->assignRole('employee');
        return $user;
    }

    private function makeProject(User $manager): Project
    {
        $project = Project::create([
            'name'        => 'Test Project',
            'description' => '',
            'start_date'  => '2024-01-01',
            'end_date'    => '2024-12-31',
            'status'      => 'active',
            'created_by'  => $manager->id,
        ]);
        $project->members()->attach($manager->id, ['role_in_project' => 'manager']);
        return $project;
    }

    public function test_manager_can_create_task_and_assign_employee(): void
    {
        $manager  = $this->makeManager();
        $employee = $this->makeEmployee();
        $project  = $this->makeProject($manager);

        $response = $this->actingAs($manager)->post('/tasks', [
            'project_id'      => $project->id,
            'title'           => 'Design the homepage',
            'description'     => 'Create mockups',
            'priority'        => 'high',
            'status'          => 'to_do',
            'due_date'        => '2024-06-30',
            'estimated_hours' => 10,
            'assigned_to'     => $employee->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('tasks', [
            'title'       => 'Design the homepage',
            'assigned_to' => $employee->id,
        ]);
    }

    public function test_employee_cannot_create_task(): void
    {
        $employee = $this->makeEmployee();
        $manager  = $this->makeManager();
        $project  = $this->makeProject($manager);
        $project->members()->attach($employee->id, ['role_in_project' => 'member']);

        $response = $this->actingAs($employee)->post('/tasks', [
            'project_id'  => $project->id,
            'title'       => 'Employee Task',
            'priority'    => 'low',
            'status'      => 'to_do',
            'due_date'    => '2024-06-30',
            'assigned_to' => $employee->id,
        ]);

        $response->assertForbidden();
    }

    public function test_employee_can_only_see_assigned_tasks(): void
    {
        $manager   = $this->makeManager();
        $employee1 = $this->makeEmployee();
        $employee2 = $this->makeEmployee();
        $project   = $this->makeProject($manager);
        $project->members()->attach([
            $employee1->id => ['role_in_project' => 'member'],
            $employee2->id => ['role_in_project' => 'member'],
        ]);

        $task1 = Task::create([
            'project_id'  => $project->id,
            'title'       => 'Task for E1',
            'description' => '',
            'priority'    => 'low',
            'status'      => 'to_do',
            'due_date'    => '2024-06-30',
            'assigned_to' => $employee1->id,
            'created_by'  => $manager->id,
        ]);

        $task2 = Task::create([
            'project_id'  => $project->id,
            'title'       => 'Task for E2',
            'description' => '',
            'priority'    => 'low',
            'status'      => 'to_do',
            'due_date'    => '2024-06-30',
            'assigned_to' => $employee2->id,
            'created_by'  => $manager->id,
        ]);

        // Employee 1 can view their own task
        $this->actingAs($employee1)->get("/tasks/{$task1->id}")->assertOk();

        // Employee 1 cannot view employee 2's task
        $this->actingAs($employee1)->get("/tasks/{$task2->id}")->assertForbidden();
    }

    public function test_employee_can_update_their_task_status(): void
    {
        $manager  = $this->makeManager();
        $employee = $this->makeEmployee();
        $project  = $this->makeProject($manager);

        $task = Task::create([
            'project_id'  => $project->id,
            'title'       => 'My Task',
            'description' => '',
            'priority'    => 'medium',
            'status'      => 'to_do',
            'due_date'    => '2024-06-30',
            'assigned_to' => $employee->id,
            'created_by'  => $manager->id,
        ]);

        $this->actingAs($employee)
             ->put("/tasks/{$task->id}", ['status' => 'in_progress'])
             ->assertRedirect();

        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'status' => 'in_progress']);
    }

    public function test_employee_cannot_update_another_employees_task(): void
    {
        $manager   = $this->makeManager();
        $employee1 = $this->makeEmployee();
        $employee2 = $this->makeEmployee();
        $project   = $this->makeProject($manager);
        $project->members()->attach([
            $employee1->id => ['role_in_project' => 'member'],
            $employee2->id => ['role_in_project' => 'member'],
        ]);

        $task = Task::create([
            'project_id'  => $project->id,
            'title'       => 'Employee2 Task',
            'priority'    => 'low',
            'status'      => 'to_do',
            'due_date'    => '2024-06-30',
            'assigned_to' => $employee2->id,
            'created_by'  => $manager->id,
        ]);

        $this->actingAs($employee1)
             ->put("/tasks/{$task->id}", ['status' => 'completed'])
             ->assertForbidden();
    }

    public function test_manager_can_update_task_in_their_project(): void
    {
        $manager  = $this->makeManager();
        $employee = $this->makeEmployee();
        $project  = $this->makeProject($manager);

        $task = Task::create([
            'project_id'  => $project->id,
            'title'       => 'Manager Task',
            'priority'    => 'low',
            'status'      => 'to_do',
            'due_date'    => '2024-06-30',
            'assigned_to' => $employee->id,
            'created_by'  => $manager->id,
        ]);

        $this->actingAs($manager)->put("/tasks/{$task->id}", [
            'title'    => 'Updated Title',
            'priority' => 'high',
            'status'   => 'in_progress',
            'due_date' => '2024-06-30',
        ])->assertRedirect();

        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'title' => 'Updated Title']);
    }

    public function test_manager_can_delete_task_in_their_project(): void
    {
        $manager  = $this->makeManager();
        $employee = $this->makeEmployee();
        $project  = $this->makeProject($manager);

        $task = Task::create([
            'project_id'  => $project->id,
            'title'       => 'To Delete Task',
            'priority'    => 'low',
            'status'      => 'to_do',
            'due_date'    => '2024-06-30',
            'assigned_to' => $employee->id,
            'created_by'  => $manager->id,
        ]);

        $this->actingAs($manager)
             ->delete("/tasks/{$task->id}")
             ->assertRedirect();

        $this->assertSoftDeleted('tasks', ['id' => $task->id]);
    }

    public function test_task_assigned_notification_is_queued(): void
    {
        Queue::fake();

        $manager  = $this->makeManager();
        $employee = $this->makeEmployee();
        $project  = $this->makeProject($manager);

        $this->actingAs($manager)->post('/tasks', [
            'project_id'  => $project->id,
            'title'       => 'Notification Task',
            'priority'    => 'medium',
            'status'      => 'to_do',
            'due_date'    => '2024-06-30',
            'assigned_to' => $employee->id,
        ]);

        Queue::assertPushed(\App\Jobs\SendTaskAssignedNotification::class);
    }
}
