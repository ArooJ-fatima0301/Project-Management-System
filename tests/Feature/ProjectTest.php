<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectTest extends TestCase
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

    private function makeAdmin(): User
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $user->assignRole('admin');
        return $user;
    }

    public function test_manager_can_create_project(): void
    {
        $manager = $this->makeManager();

        $response = $this->actingAs($manager)->post('/projects', [
            'name'        => 'Test Project',
            'description' => 'A test project',
            'start_date'  => '2024-01-01',
            'end_date'    => '2024-12-31',
            'status'      => 'active',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('projects', ['name' => 'Test Project']);
    }

    public function test_employee_cannot_create_project(): void
    {
        $employee = $this->makeEmployee();

        $response = $this->actingAs($employee)->post('/projects', [
            'name'        => 'Unauthorized Project',
            'description' => 'Should fail',
            'start_date'  => '2024-01-01',
            'end_date'    => '2024-12-31',
            'status'      => 'active',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseMissing('projects', ['name' => 'Unauthorized Project']);
    }

    public function test_manager_can_update_own_project(): void
    {
        $manager = $this->makeManager();

        $project = Project::create([
            'name'        => 'Old Name',
            'description' => 'Old description',
            'start_date'  => '2024-01-01',
            'end_date'    => '2024-12-31',
            'status'      => 'active',
            'created_by'  => $manager->id,
        ]);
        $project->members()->attach($manager->id, ['role_in_project' => 'manager']);

        $response = $this->actingAs($manager)->put("/projects/{$project->id}", [
            'name'       => 'Updated Name',
            'start_date' => '2024-01-01',
            'end_date'   => '2024-12-31',
            'status'     => 'completed',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('projects', ['name' => 'Updated Name']);
    }

    public function test_manager_cannot_update_another_managers_project(): void
    {
        $manager1 = $this->makeManager();
        $manager2 = $this->makeManager();

        $project = Project::create([
            'name'        => 'Manager1 Project',
            'description' => '',
            'start_date'  => '2024-01-01',
            'end_date'    => '2024-12-31',
            'status'      => 'active',
            'created_by'  => $manager1->id,
        ]);
        $project->members()->attach($manager1->id, ['role_in_project' => 'manager']);

        $response = $this->actingAs($manager2)->put("/projects/{$project->id}", [
            'name'       => 'Hacked Name',
            'start_date' => '2024-01-01',
            'end_date'   => '2024-12-31',
            'status'     => 'active',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseMissing('projects', ['name' => 'Hacked Name']);
    }

    public function test_manager_can_delete_own_project(): void
    {
        $manager = $this->makeManager();

        $project = Project::create([
            'name'        => 'To Delete',
            'description' => '',
            'start_date'  => '2024-01-01',
            'end_date'    => '2024-12-31',
            'status'      => 'active',
            'created_by'  => $manager->id,
        ]);
        $project->members()->attach($manager->id, ['role_in_project' => 'manager']);

        $this->actingAs($manager)
             ->delete("/projects/{$project->id}")
             ->assertRedirect();

        $this->assertSoftDeleted('projects', ['id' => $project->id]);
    }

    public function test_admin_can_delete_any_project(): void
    {
        $admin   = $this->makeAdmin();
        $manager = $this->makeManager();

        $project = Project::create([
            'name'       => 'Admin Delete Test',
            'start_date' => '2024-01-01',
            'end_date'   => '2024-12-31',
            'status'     => 'active',
            'created_by' => $manager->id,
        ]);

        $this->actingAs($admin)
             ->delete("/projects/{$project->id}")
             ->assertRedirect();

        $this->assertSoftDeleted('projects', ['id' => $project->id]);
    }

    public function test_project_end_date_must_be_after_start_date(): void
    {
        $manager = $this->makeManager();

        $response = $this->actingAs($manager)->post('/projects', [
            'name'       => 'Bad Dates',
            'start_date' => '2024-12-31',
            'end_date'   => '2024-01-01',
            'status'     => 'active',
        ]);

        $response->assertSessionHasErrors('end_date');
    }

    public function test_employee_can_view_assigned_project(): void
    {
        $manager  = $this->makeManager();
        $employee = $this->makeEmployee();

        $project = Project::create([
            'name'       => 'Employee Project',
            'start_date' => '2024-01-01',
            'end_date'   => '2024-12-31',
            'status'     => 'active',
            'created_by' => $manager->id,
        ]);
        $project->members()->attach([
            $manager->id  => ['role_in_project' => 'manager'],
            $employee->id => ['role_in_project' => 'member'],
        ]);

        $this->actingAs($employee)
             ->get("/projects/{$project->id}")
             ->assertOk();
    }

    public function test_employee_cannot_view_unassigned_project(): void
    {
        $manager  = $this->makeManager();
        $employee = $this->makeEmployee();

        $project = Project::create([
            'name'       => 'Manager Only Project',
            'start_date' => '2024-01-01',
            'end_date'   => '2024-12-31',
            'status'     => 'active',
            'created_by' => $manager->id,
        ]);
        $project->members()->attach($manager->id, ['role_in_project' => 'manager']);

        $this->actingAs($employee)
             ->get("/projects/{$project->id}")
             ->assertForbidden();
    }
}
