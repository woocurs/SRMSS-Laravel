<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_login_and_view_dashboard(): void
    {
        $user = User::factory()->create(['email' => 'admin@srmss.test', 'role' => 'admin']);

        $this->post(route('login.store'), [
            'email' => 'admin@srmss.test',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->actingAs($user)->get(route('dashboard'))->assertOk();
    }

    public function test_staff_cannot_manage_drivers(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $this->actingAs($staff)->get(route('drivers.index'))->assertForbidden();
    }
}
