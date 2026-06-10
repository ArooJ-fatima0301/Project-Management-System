<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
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

    private function tokenFor(User $user): string
    {
        return $user->createToken('test')->plainTextToken;
    }

    // ─── Auth ─────────────────────────────────────────────────────────

    public function test_api_can_register_user(): void
    {
        $response = $this->postJson('/api/v1/register', [
            'name'                  => 'API User',
            'email'                 => 'apiuser@example.com',
            'password'              => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertStatus(201)
                 ->assertJsonStructure([
                     'success', 'message',
                     'data' => ['user', 'token'],
                 ]);
    }

    public function test_api_registered_user_gets_employee_role(): void
    {
        $this->postJson('/api/v1/register', [
            'name'                  => 'API Employee',
            'email'                 => 'apiemp@example.com',
            'password'              => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $user = User::where('email', 'apiemp@example.com')->first();
        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole('employee'));
    }

    public function test_api_can_login_and_get_token(): void
    {
        $user = User::factory()->create(['password' => bcrypt('password')]);
        $user->assignRole('employee');

        $response = $this->postJson('/api/v1/login', [
            'email'    => $user->email,
            'password' => 'password',
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure(['success', 'data' => ['token', 'user']]);
    }

    public function test_api_deactivated_user_cannot_login(): void
    {
        $user = User::factory()->inactive()->create(['password' => bcrypt('password')]);
        $user->assignRole('employee');

        $response = $this->postJson('/api/v1/login', [
            'email'    => $user->email,
            'password' => 'password',
        ]);

        $response->assertStatus(403);
    }

    public function test_api_protected_routes_require_token(): void
    {
        $this->getJson('/api/v1/projects')->assertStatus(401);
        $this->getJson('/api/v1/tasks')->assertStatus(401);
        $this->getJson('/api/v1/dashboard')->assertStatus(401);
    }

    public function test_api_returns_consistent_error_structure_on_bad_login(): void
    {
        $response = $this->postJson('/api/v1/login', [
            'email'    => 'nobody@example.com',
            'password' => 'wrong',
        ]);

        $response->assertStatus(401)
                 ->assertJsonStructure(['success', 'message']);
    }

    public function test_api_me_returns_authenticated_user(): void
    {
        $manager = $this->makeManager();

        $response = $this->withToken($this->tokenFor($manager))->getJson('/api/v1/me');

        $response->assertStatus(200)
                 ->assertJsonPath('data.email', $manager->email);
    }

    // ─── Dashboard ────────────────────────────────────────────────────

    public function test_api_authenticated_user_can_get_dashboard(): void
    {
        $manager = $this->makeManager();

        $response = $this->withToken($this->tokenFor($manager))->getJson('/api/v1/dashboard');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success', 'data' => [
                         'total_projects', 'active_projects', 'completed_projects',
                         'pending_tasks', 'completed_tasks', 'overdue_tasks',
                     ],
                 ]);
    }

    // ─── Projects ─────────────────────────────────────────────────────

    public function test_api_manager_can_create_project(): void
    {
        $manager = $this->makeManager();

        $response = $this->withToken($this->tokenFor($manager))->postJson('/api/v1/projects', [
            'name'        => 'API Project',
            'description' => 'Created via API',
            'start_date'  => '2024-01-01',
            'end_date'    => '2024-12-31',
            'status'      => 'active',
        ]);

        $response->assertStatus(201)
                 ->assertJsonPath('data.name', 'API Project');
    }

    public function test_api_employee_cannot_create_project(): void
    {
        $employee = $this->makeEmployee();

        $response = $this->withToken($this->tokenFor($employee))->postJson('/api/v1/projects', [
            'name'       => 'Unauthorized Project',
            'start_date' => '2024-01-01',
            'end_date'   => '2024-12-31',
            'status'     => 'active',
        ]);

        $response->assertStatus(403);
    }

    public function test_api_project_list_returns_pagination_metadata(): void
    {
        $manager = $this->makeManager();

        $response = $this->withToken($this->tokenFor($manager))->getJson('/api/v1/projects');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success', 'data' => [
                         'projects',
                         'pagination' => [
                             'total', 'per_page', 'current_page', 'last_page',
                         ],
                     ],
                 ]);
    }

    public function test_api_manager_can_update_own_project(): void
    {
        $manager = $this->makeManager();
        $project = Project::create([
            'name'       => 'Old Name',
            'start_date' => '2024-01-01',
            'end_date'   => '2024-12-31',
            'status'     => 'planning',
            'created_by' => $manager->id,
        ]);
        $project->members()->attach($manager->id, ['role_in_project' => 'manager']);

        $response = $this->withToken($this->tokenFor($manager))->putJson("/api/v1/projects/{$project->id}", [
            'name'   => 'Updated Name',
            'status' => 'active',
        ]);

        $response->assertStatus(200)
                 ->assertJsonPath('data.name', 'Updated Name');
    }

    public function test_api_manager_can_delete_own_project(): void
    {
        $manager = $this->makeManager();
        $project = Project::create([
            'name'       => 'To Delete',
            'start_date' => '2024-01-01',
            'end_date'   => '2024-12-31',
            'status'     => 'planning',
            'created_by' => $manager->id,
        ]);
        $project->members()->attach($manager->id, ['role_in_project' => 'manager']);

        $response = $this->withToken($this->tokenFor($manager))->deleteJson("/api/v1/projects/{$project->id}");

        $response->assertStatus(200);
        $this->assertSoftDeleted('projects', ['id' => $project->id]);
    }

    // ─── Tasks ────────────────────────────────────────────────────────

    public function test_api_manager_can_create_task(): void
    {
        $manager  = $this->makeManager();
        $employee = $this->makeEmployee();
        $project  = Project::create([
            'name'       => 'API Task Project',
            'start_date' => '2024-01-01',
            'end_date'   => '2024-12-31',
            'status'     => 'active',
            'created_by' => $manager->id,
        ]);
        $project->members()->attach($manager->id, ['role_in_project' => 'manager']);

        $response = $this->withToken($this->tokenFor($manager))->postJson('/api/v1/tasks', [
            'project_id'      => $project->id,
            'title'           => 'API Task',
            'priority'        => 'high',
            'status'          => 'to_do',
            'due_date'        => '2024-06-30',
            'estimated_hours' => 8,
            'assigned_to'     => $employee->id,
        ]);

        $response->assertStatus(201)
                 ->assertJsonPath('data.title', 'API Task');
    }

    public function test_api_employee_can_update_own_task_status(): void
    {
        $manager  = $this->makeManager();
        $employee = $this->makeEmployee();
        $project  = Project::create([
            'name'       => 'Task Project',
            'start_date' => '2024-01-01',
            'end_date'   => '2024-12-31',
            'status'     => 'active',
            'created_by' => $manager->id,
        ]);
        $project->members()->attach([
            $manager->id  => ['role_in_project' => 'manager'],
            $employee->id => ['role_in_project' => 'member'],
        ]);

        $task = Task::create([
            'project_id'  => $project->id,
            'title'       => 'My Task',
            'priority'    => 'medium',
            'status'      => 'to_do',
            'due_date'    => '2024-06-30',
            'assigned_to' => $employee->id,
            'created_by'  => $manager->id,
        ]);

        $response = $this->withToken($this->tokenFor($employee))->putJson("/api/v1/tasks/{$task->id}", [
            'status' => 'in_progress',
        ]);

        $response->assertStatus(200)
                 ->assertJsonPath('data.status', 'in_progress');
    }

    public function test_api_employee_cannot_view_unassigned_task(): void
    {
        $manager   = $this->makeManager();
        $employee1 = $this->makeEmployee();
        $employee2 = $this->makeEmployee();
        $project   = Project::create([
            'name'       => 'Project',
            'start_date' => '2024-01-01',
            'end_date'   => '2024-12-31',
            'status'     => 'active',
            'created_by' => $manager->id,
        ]);
        $project->members()->attach([
            $manager->id   => ['role_in_project' => 'manager'],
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

        $this->withToken($this->tokenFor($employee1))->getJson("/api/v1/tasks/{$task->id}")
             ->assertStatus(403);
    }

    public function test_api_task_list_returns_pagination_metadata(): void
    {
        $manager = $this->makeManager();

        $response = $this->withToken($this->tokenFor($manager))->getJson('/api/v1/tasks');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success', 'data' => [
                         'tasks',
                         'pagination' => ['total', 'per_page', 'current_page', 'last_page'],
                     ],
                 ]);
    }
}
