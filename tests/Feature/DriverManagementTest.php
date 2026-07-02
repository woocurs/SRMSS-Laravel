<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DriverManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_supervisor_can_create_driver(): void
    {
        $supervisor = User::factory()->create(['role' => 'supervisor']);

        $this->actingAs($supervisor)->post(route('drivers.store'), [
            'employee_no' => 'DRV-9001',
            'name' => 'Nimal Perera',
            'phone' => '0771234567',
            'email' => 'nimal@example.test',
            'license_number' => 'LIC-9001',
            'license_class' => 'D',
            'license_expires_at' => now()->addYear()->toDateString(),
            'availability_status' => 'available',
            'years_experience' => 8,
        ])->assertRedirect(route('drivers.index'));

        $this->assertDatabaseHas('drivers', ['employee_no' => 'DRV-9001']);
    }
}
