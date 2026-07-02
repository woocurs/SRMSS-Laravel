<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Driver;
use App\Models\FuelLog;
use App\Models\Schedule;
use App\Models\TransportRoute;
use App\Models\Vehicle;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'stats' => [
                'active_routes' => TransportRoute::where('status', 'active')->count(),
                'available_drivers' => Driver::where('availability_status', 'available')->count(),
                'available_vehicles' => Vehicle::where('availability_status', 'available')->count(),
                'today_schedules' => Schedule::whereDate('service_date', today())->count(),
                'monthly_fuel_cost' => FuelLog::whereMonth('fuel_date', now()->month)->sum('total_cost'),
            ],
            'schedules' => Schedule::with(['route', 'driver', 'vehicle'])->latest('service_date')->take(8)->get(),
            'activities' => ActivityLog::with('user')->latest()->take(8)->get(),
            'vehicleUtilization' => Vehicle::selectRaw('availability_status, count(*) as total')->groupBy('availability_status')->pluck('total', 'availability_status'),
            'driverSummary' => Driver::selectRaw('availability_status, count(*) as total')->groupBy('availability_status')->pluck('total', 'availability_status'),
        ]);
    }
}
