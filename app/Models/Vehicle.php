<?php

namespace App\Models;

use Database\Factories\VehicleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    /** @use HasFactory<VehicleFactory> */
    use HasFactory;

    protected $fillable = [
        'fleet_no',
        'registration_no',
        'make',
        'model',
        'year',
        'capacity',
        'mileage_km',
        'fuel_type',
        'fuel_tank_capacity_liters',
        'availability_status',
        'last_service_at',
        'next_service_due_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'capacity' => 'integer',
            'mileage_km' => 'integer',
            'fuel_tank_capacity_liters' => 'decimal:2',
            'last_service_at' => 'date',
            'next_service_due_at' => 'date',
        ];
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function fuelLogs(): HasMany
    {
        return $this->hasMany(FuelLog::class);
    }

    public function maintenanceRecords(): HasMany
    {
        return $this->hasMany(MaintenanceRecord::class);
    }
}
