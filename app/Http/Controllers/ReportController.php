<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\FuelLog;
use App\Models\Schedule;
use App\Models\Vehicle;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('reports.index', [
            'driverCount' => Driver::count(),
            'vehicleCount' => Vehicle::count(),
            'fuelCost' => FuelLog::sum('total_cost'),
            'completedSchedules' => Schedule::where('status', 'completed')->count(),
        ]);
    }

    public function schedules(): View
    {
        return view('reports.schedules', [
            'schedules' => Schedule::with(['route', 'driver', 'vehicle'])->latest('service_date')->get(),
        ]);
    }
}
