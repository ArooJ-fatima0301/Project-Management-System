<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    private function makeAdmin(): User
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $user->assignRole('admin');
        return $user;
    }

    private function makeEmployee(): User
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $user->assignRole('employee');
        return $user;
    }

    public function test_admin_can_view_users_list(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->get('/admin/users')->assertOk();
    }

    public function test_non_admin_cannot_access_admin_panel(): void
    {
        $employee = $this->makeEmployee();

        $this->actingAs($employee)->get('/admin/users')->assertForbidden();
    }

    public function test_admin_can_update_user_role(): void
    {
        $admin    = $this->makeAdmin();
        $employee = $this->makeEmployee();

        $this->actingAs($admin)->put("/admin/users/{$employee->id}", [
            'name'  => $employee->name,
            'email' => $employee->email,
            'role'  => 'manager',
        ])->assertRedirect(route('admin.users.index'));

        $employee->refresh();
        $this->assertTrue($employee->hasRole('manager'));
        $this->assertFalse($employee->hasRole('employee'));
    }

    public function test_admin_can_toggle_user_active_status(): void
    {
        $admin    = $this->makeAdmin();
        $employee = $this->makeEmployee();

        $this->assertTrue($employee->is_active);

        $this->actingAs($admin)->patch("/admin/users/{$employee->id}/toggle-active")
             ->assertRedirect();

        $employee->refresh();
        $this->assertFalse($employee->is_active);

        // Toggle back
        $this->actingAs($admin)->patch("/admin/users/{$employee->id}/toggle-active")
             ->assertRedirect();

        $employee->refresh();
        $this->assertTrue($employee->is_active);
    }

    public function test_admin_cannot_deactivate_themselves(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->patch("/admin/users/{$admin->id}/toggle-active")
             ->assertForbidden();
    }

    public function test_admin_can_delete_user(): void
    {
        $admin    = $this->makeAdmin();
        $employee = $this->makeEmployee();

        $this->actingAs($admin)->delete("/admin/users/{$employee->id}")
             ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $employee->id]);
    }

    public function test_admin_cannot_delete_themselves(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->delete("/admin/users/{$admin->id}")
             ->assertForbidden();
    }

    public function test_admin_can_search_users_by_name(): void
    {
        $admin = $this->makeAdmin();
        User::factory()->create(['name' => 'John Doe', 'email_verified_at' => now()]);

        $response = $this->actingAs($admin)->get('/admin/users?search=John');

        $response->assertOk()->assertSee('John Doe');
    }

    public function test_admin_can_filter_users_by_role(): void
    {
        $admin = $this->makeAdmin();
        $this->makeEmployee(); // create an employee

        $response = $this->actingAs($admin)->get('/admin/users?role=employee');

        $response->assertOk();
    }
}
