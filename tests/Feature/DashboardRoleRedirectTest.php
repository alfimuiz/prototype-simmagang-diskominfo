<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardRoleRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_is_redirected_to_admin_dashboard(): void
    {
        $this->seed();

        $user = User::factory()->create(['role' => UserRole::Admin->value]);
        $user->assignRole(UserRole::Admin->value);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_mahasiswa_is_redirected_to_mahasiswa_dashboard(): void
    {
        $this->seed();

        $user = User::factory()->create(['role' => UserRole::Mahasiswa->value]);
        $user->assignRole(UserRole::Mahasiswa->value);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertRedirect(route('mahasiswa.dashboard'));
    }
}
