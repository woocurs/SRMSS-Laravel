<?php

namespace Tests\Unit;

use App\Models\Driver;
use App\Models\Schedule;
use App\Models\TransportRoute;
use App\Models\Vehicle;
use App\Services\ScheduleConflictService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleConflictServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_detects_overlapping_driver_or_vehicle_booking(): void
    {
        $route = TransportRoute::factory()->create();
        $driver = Driver::factory()->create();
        $vehicle = Vehicle::factory()->create();

        Schedule::factory()->create([
            'transport_route_id' => $route->id,
            'driver_id' => $driver->id,
            'vehicle_id' => $vehicle->id,
            'service_date' => '2026-07-02',
            'departure_time' => '08:00',
            'arrival_time' => '10:00',
        ]);

        $conflict = app(ScheduleConflictService::class)->hasConflict([
            'transport_route_id' => $route->id,
            'driver_id' => $driver->id,
            'vehicle_id' => $vehicle->id,
            'service_date' => '2026-07-02',
            'departure_time' => '09:00',
            'arrival_time' => '11:00',
        ]);

        $this->assertTrue($conflict);
    }
}
