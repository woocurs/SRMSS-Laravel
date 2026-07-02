<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Driver;
use App\Models\DriverAssignment;
use App\Models\FuelLog;
use App\Models\MaintenanceRecord;
use App\Models\Schedule;
use App\Models\TransportRoute;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->create(['name' => 'Depot Admin', 'email' => 'admin@srmss.test', 'role' => 'admin']);
        User::factory()->create(['name' => 'Route Supervisor', 'email' => 'supervisor@srmss.test', 'role' => 'supervisor']);
        User::factory()->create(['name' => 'Depot Staff', 'email' => 'staff@srmss.test', 'role' => 'staff']);

        $drivers = Driver::factory(12)->create();
        $vehicles = Vehicle::factory(10)->create();
        $routes = TransportRoute::factory(6)->create();

        $routes->each(function (TransportRoute $route): void {
            foreach (['Main Stand', 'Central Market', 'Hospital Junction', 'Terminal'] as $index => $name) {
                $route->stops()->create([
                    'stop_order' => $index + 1,
                    'name' => $name,
                    'distance_from_origin_km' => $index * 4.5,
                ]);
            }
        });

        for ($i = 0; $i < 8; $i++) {
            $schedule = Schedule::factory()->create([
                'transport_route_id' => $routes[$i % $routes->count()]->id,
                'driver_id' => $drivers[$i % $drivers->count()]->id,
                'vehicle_id' => $vehicles[$i % $vehicles->count()]->id,
                'service_date' => now()->addDays($i)->toDateString(),
                'departure_time' => sprintf('%02d:00', 6 + $i),
                'arrival_time' => sprintf('%02d:30', 8 + $i),
            ]);

            DriverAssignment::factory()->create([
                'driver_id' => $schedule->driver_id,
                'vehicle_id' => $schedule->vehicle_id,
                'transport_route_id' => $schedule->transport_route_id,
                'schedule_id' => $schedule->id,
                'assigned_date' => $schedule->service_date,
                'start_time' => $schedule->departure_time,
                'end_time' => $schedule->arrival_time,
            ]);
        }

        $vehicles->each(function (Vehicle $vehicle) use ($admin): void {
            FuelLog::factory(2)->create(['vehicle_id' => $vehicle->id, 'recorded_by' => $admin->id]);
            MaintenanceRecord::factory()->create(['vehicle_id' => $vehicle->id]);
        });

        ActivityLog::factory(10)->create(['user_id' => $admin->id]);
    }
}
